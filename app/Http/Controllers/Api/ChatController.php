<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Package;
use App\Models\SpecialPackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\AppInfo;
use Kutia\Larafirebase\Facades\Larafirebase;

class ChatController extends Controller
{
    private $user;

    public function __construct(Request $request)
    {
        $this->middleware(function ($request, $next) {
            $this->user = User::find(request()->user()->id);

            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $authUserId = $this->user->id;
        $users = User::select('users.*')
            ->where(function ($q) {
                $q->whereHas('sentMessage')
                    ->orWhereHas('receivedMessage');
            })
            ->selectSub(function ($query) use ($authUserId) {
                $query->select('created_at')
                    ->from('messages')
                    ->where(function ($q) {
                        $q->whereColumn('users.id', 'messages.sender_id')
                            ->where('messages.receiver_id', request()->user()->id);
                    })
                    ->orWhere(function ($q) {
                        $q->whereColumn('users.id', 'messages.receiver_id')
                            ->where('messages.sender_id', request()->user()->id);
                    })
                    ->orderByDesc('created_at')
                    ->limit(1);
            }, 'last_message_time')
            ->selectSub(function ($query) use ($authUserId) {
                $query->select('content')
                    ->from('messages')
                    ->where(function ($q) {
                        $q->whereColumn('users.id', 'messages.sender_id')
                            ->where('messages.receiver_id', request()->user()->id);
                    })
                    ->orWhere(function ($q) {
                        $q->whereColumn('users.id', 'messages.receiver_id')
                            ->where('messages.sender_id', request()->user()->id);
                    })
                    ->orderByDesc('created_at')
                    ->limit(1);
            }, 'last_message_content')
            ->orderByDesc('last_message_time')
            ->where('users.id', '!=', $authUserId)
            ->paginate(100);

        return success($users);
    }

    public function deleteUserChat(User $user)
    {

        Message::where(function ($q) use ($user) {
            $q->where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id);
        })->where(function ($q) {
            $q->where('sender_id', $this->user->id)
                ->orWhere('receiver_id', $this->user->id);
        })->delete();
        $fcmTokens = User::find($user->id)->fcmTokens()->pluck('fcm_token')->toArray();

        Larafirebase::withTitle('chat deletion event')
            ->withBody('chat deletion event')
            ->withSound('default')
            ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
            ->withPriority('high')
            ->withAdditionalData(
                [
                    'user_id' => $this->user->id,
                ]
            )
            ->sendNotification($fcmTokens);
        return success(['success' => true], 200);
    }


    public function userMessages($userId, Request $request)
    {
        $isAdminApi = str_contains($request->url(), 'admin');
        if ($isAdminApi) {
            $request->validate([
                'reported_by' => 'required|exists:users,id'
            ]);
        }
        $messages = Message::where(function ($query) use ($userId, $isAdminApi, $request) {
            $query->where('sender_id', $isAdminApi ? $request->reported_by : auth()->id())->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($userId, $isAdminApi, $request) {
            $query->where('sender_id', $userId)->where('receiver_id', $isAdminApi ? $request->reported_by : auth()->id());
        });
        // ->orderBy('created_at', 'desc')->paginate(100);



        $limit = 100;

        if ($request->fmid && $request->fmid != -1) {
            $messages->where('id', '<', $request->fmid);
        } elseif ($request->lmid && $request->lmid != -1) {
            $messages->where('id', '>=', $request->lmid);
            $limit = $messages->count();
        }
        $messages = $messages->orderBy('id', 'desc')->paginate($limit);


        $messages->getCollection()->transform(function ($message) use ($isAdminApi, $request) {
            $message->is_sent_by_auth_user = $message->sender_id == ($isAdminApi ? $request->reported_by : auth()->id());
            return $message;
        });
        $lastReceivedMessage = Message::where('receiver_id', $isAdminApi ? $request->reported_by : auth()->id())->where('sender_id', $userId)
            ->orderBy('id', 'DESC')->first();
        if (!$isAdminApi) {
            if ($lastReceivedMessage && !$lastReceivedMessage->read_at) {
                $senderUser = User::find($userId);
                $fcmTokens = $senderUser->fcmTokens()->pluck('fcm_token')->toArray();
                Larafirebase::withTitle('message read event')
                    ->withBody('message read event')
                    ->withSound('default')
                    ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
                    ->withPriority('high')
                    ->withAdditionalData(
                        [
                            'user_id' => auth()->id(),
                        ]
                    )
                    ->sendNotification($fcmTokens);
            }
            Message::where('receiver_id', auth()->id())->where('sender_id', $userId)
                ->whereNull('read_at')
                ->update(['read_at' => Carbon::now()]);
            $this->user->notifications()->where('model_id', $userId)
                ->where('state', Constants::NEW_MESSAGE_NOTIFICATION_STATE)
                // ->update(['has_read' => 1]);
                ->delete();
        }
        return success($messages);
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, User $user)
    {

        $freeMessagesCount = AppInfo::where("key", "free_messages_count")->first()->value;

        $specialPackages = SpecialPackage::where("dropdown_list_item_id", $this->user->country_id)
            ->where("gender", $this->user->gender)->get();

        $freePackageIds = $specialPackages->pluck('package_id')->unique()->toArray();

        $packages = Package::whereIn('id', $freePackageIds)->get();

            foreach ($packages as $package) {
                $this->user->packages()->syncWithoutDetaching([
                    $package->id => [
                        'active_until' => now()->addDays($package->duration),         
                        'messages_count' => $package->messages_count,                     
                        'used_messages' => 0,                        
                    ]
                ]);
                
            }

        // if (!empty($freePackageIds)) {
        //     $this->user->packages()->syncWithoutDetaching($freePackageIds);
        // }


            $userSentMessages = $this->user->messages()->count();
            if ($userSentMessages <= $freeMessagesCount) {
                //return true;
            }

            if (
                !$this->user->packages()
                    ->where('active_until', '>', Carbon::now())
                    ->whereRaw("used_messages < user_package.messages_count")->exists()
            ) {
                 abort(403);
            } 

        



        $request->validate([
            'content' => 'required'
        ]);
        if (
            $this->user->ignoredByMeUsers()->where('users.id', $user->id)->exists()
            || $this->user->ignoringUsers()->where('users.id', $user->id)->exists()
        ) {
            return error([__('messages.can_not_chat_this_user')], __('messages.can_not_chat_this_user'), 403);
        }

        $package = $this->user->packages()->
            where('active_until', '>', Carbon::now())->
            whereRaw("used_messages < user_package.messages_count")->get()->
            sortBy(function ($package) use ($freePackageIds) {

                return in_array($package->id, $freePackageIds) ? 0 : 1;

            })->first();

        if ($package) {

            //     $pivot = \DB::table('user_package')
            //     ->where('user_id', $this->user->id)
            //    ->where('package_id', $package->id)->first();

            //    if ($pivot) {
            //     \DB::table('user_package')
            //         ->where('id', $pivot->id)
            //         ->update([
            //             'used_messages' => $pivot->used_messages + 1
            //         ]);
            // }

            $this->user->packages()->updateExistingPivot($package->id, [
                'used_messages' => $package->pivot->used_messages + 1
            ]);

        }
        




        $newMessage = Message::create([
            'sender_id' => $this->user->id,
            'receiver_id' => $user->id,
            'content' => $request->input('content')
        ]);



        $fcmTokens = User::find($user->id)->fcmTokens()->pluck('fcm_token')->toArray();
        Larafirebase::withTitle($this->user->name)
            ->withBody($newMessage->content)
            ->withSound('default')
            ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
            ->withPriority('high')
            ->withAdditionalData(
                [
                    'user' => $this->user->id,
                    'username' => $this->user->name,
                    'image' => $this->user->image,
                    'content' => $newMessage->content,
                    'created_at' => $newMessage->created_at,
                    'message_id' => $newMessage->id,
                    'notifiable' => $user->settings->new_messages_notify,
                ]
            )
            ->sendNotification($fcmTokens);
        if ($user->settings->new_messages_notify) {
            $description = [
                'ar' => substr($newMessage->content, 0, 50) . ((strlen($newMessage->content) > 50) ? ' ...' : ''),
                'en' => substr($newMessage->content, 0, 50) . ((strlen($newMessage->content) > 50) ? ' ...' : ''),
            ];
            $title = [
                'ar' => __('notifications.new_message_title', ['name' => $this->user->name], 'ar'),
                'en' => __('notifications.new_message_title', ['name' => $this->user->name], 'en'),
            ];
            pushNotification(
                $title,
                $description,
                Constants::NEW_MESSAGE_NOTIFICATION_TYPE,
                Constants::NEW_MESSAGE_NOTIFICATION_STATE,
                $user,
                class_basename($this->user),
                $this->user->id,
            );
        }
        $this->user->notifications()->where('model_id', $user->id)
            ->where('state', Constants::NEW_MESSAGE_NOTIFICATION_STATE)
            // ->update(['has_read' => 1]);
            ->delete();
        return success($newMessage, 201);
    }

    public function delete(User $user, Message $message)
    {
        if ($this->user->id == $message->sender_id) {
            $receiverUser = $message->receiver;
            $fcmTokens = $receiverUser->fcmTokens()->pluck('fcm_token')->toArray();
        } else {
            $senderUser = $message->sender;
            $fcmTokens = $senderUser->fcmTokens()->pluck('fcm_token')->toArray();
        }

        Larafirebase::withTitle('message deletion event')
            ->withBody('message deletion event')
            ->withSound('default')
            ->withClickAction('FLUTTER_NOTIFICATION_CLICK')
            ->withPriority('high')
            ->withAdditionalData(
                [
                    'message_id' => $message->id,
                    'user_id' => $user->id,
                ]
            )
            ->sendNotification($fcmTokens);
        $message->delete();
        return success(['success' => true], 200);
    }
}
