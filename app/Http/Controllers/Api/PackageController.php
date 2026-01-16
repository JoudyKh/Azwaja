<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Package\StorePackageRequest;
use App\Http\Requests\Package\UpdatePackageRequest;
use App\Http\Resources\Package\PackageResource;
use App\Models\SpecialPackage;
use App\Models\User;
use App\Http\Resources\Package\UserPackageResource;
use App\Models\Package;
use App\Models\UserPackage;

use illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\Pack;
use Illuminate\Support\Facades\DB;

use Storage;

use Symfony\Component\Mime\Test\Constraint\EmailSubjectContains;


class PackageController extends Controller
{
    /**
     * @OA\Get(
     *     path="/admin/packages",
     *     tags={"Admin", "Admin - Packages"},
     *     security={{ "bearerAuth": {} }},
     *     summary="Get all packages",
     *     @OA\Response(response=200, description="List all packages")
     * )
     * @OA\Get(
     *     path="/packages",
     *     tags={"App", "App - Packages"},
     *     @OA\Parameter(
     *         name="active",
     *         in="path",
     *         description="pass it as 1 to get the active packages of the auth user . ",
     *         required=true,
     *
     *     ),
     *     security={{ "bearerAuth": {} }},
     *     summary="Get all packages",
     *     @OA\Response(response=200, description="List all packages")
     * )
     */
    public function index(Request $request)
    {
        auth('sanctum')->user();
        $packages = [];


        $packagesQuery = Package::query();

        if ($request->has('is_free')) {
            $packagesQuery->where('is_free', $request->is_free);
        }

        if ($request->has('user_id')) {
           $user = User::find($request->user_id);
           $packagesQuery =  $user->packages();
        }

        $packages = $packagesQuery->get();


        $packages = PackageResource::collection($packages);


        return success($packages);
    }

    public function showUserPackages(User $user,Request $request){
        $packages = [];
        $packages = UserPackageResource::collection($user->packages()->get());
        return success($packages);
    }



    public function showMine()
    {
        $user = auth('sanctum')->user();
        $packages = [];
        $packages = UserPackageResource::collection($user->packages()->get());


        $total = $user->packages()->get()->sum(function ($package) {
            return $package->pivot->messages_count - $package->pivot->used_messages;
        });


        $data = [
            'total_remaining_messages' => $total,
            "packages" => $packages,
        ];
        return success(
            $data
        );
    }


    public function subscribe(User $user, Request $request)
    {
        $request->validate(
            [
                'package_id' => 'required|exists:packages,id',
            ]
        );

        $package = Package::find($request->package_id);

        $messages_count = intval($package->messages_count ?? 0);
        $data = [
            'created_at' => Carbon::now(),
            'messages_count' => $messages_count,
            
            'used_messages' => 0,
            'active_until' => Carbon::now()->addDays($package->duration ?? 30),
        ];
        $user->packages()->attach($package->id, $data);
        return ["success" => true];
    }

    public function unsubscribe(Request $request)
    {
        $request->validate([
            'user_package_id' => 'required|exists:user_package,id',
        ]);

        DB::table('user_package')->where('id',$request->user_package_id)->delete();

        return ['success' => true];
    }



    public function specials(Request $request)
    {
        auth('sanctum')->user();

        $specialPackages = SpecialPackage::with(['package', 'dropdownListItem'])->get();

        //    if($request->has('is_free')){
        //       $packages = Package::where('is_free',$request->is_free)->get();
        //    }else{
        //     $packages = Package::all();
        //    }

        return success($specialPackages);
    }

    public function addSpecial(Request $request)
    {
        $request->validate(
            [
                'package_id' => 'required|exists:packages,id',
                'dropdown_list_item_id' => 'required|exists:dropdown_list_items,id',
                'MALE' => 'string'
            ]
        );
        $package = Package::find($request->package_id);

        if ($package->is_free != 1) {
            throw new HttpResponseException(response()->json(
                [
                    'message' => "لانشاء باقة خاصة يجب اختيار باقة مجانية"
                ],
                422
            ));
        }
        $data = [
            'package_id' => $request->package_id,
            'dropdown_list_item_id' => $request->dropdown_list_item_id,
            'gender' => $request->gender,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
        SpecialPackage::create($data);
        return ["success" => true];
    }

    public function deleteSpecial($id, Request $request)
    {
        // ✅ جلب الـ record
        $specialPackage = SpecialPackage::findOrFail($id);

        // ✅ حذفه
        $specialPackage->delete();

        return response()->json([
            'message' => 'Special Package deleted successfully'
        ]);
    }




    /**
     * @OA\Post(
     *     path="/admin/packages",
     *     summary="Create a new package",
     *     security={{ "bearerAuth": {} }},
     *     tags={"Admin", "Admin - Packages"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="name_ar", type="string", description="Name of the package ar "),
     *                 @OA\Property(property="name_en", type="string", description="Name of the package"),
     *                 @OA\Property(property="image", type="string", format="binary", nullable=true, description="Optional image file"),
     *                 @OA\Property(property="features", type="string", description="Comma-separated features"),
     *                 @OA\Property(property="duration", type="integer", description="Duration of the package"),
     *                 @OA\Property(property="old_price", type="number", nullable=true, description="Optional old price"),
     *                 @OA\Property(property="new_price", type="number", description="New price")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Package created successfully")
     * )
     */
    public function store(StorePackageRequest $request)
    {
        $data = $request->validated();


        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images/packages', 'public');
        }

        if ($data['is_free'] == null) {
            unset($data['is_free']);
        }
        $data['name'] = [
            'ar' => $request->name_ar,
            'en' => $request->name_en,
        ];
        $package = Package::create($data);
        return success($package, 201);
    }

    /**
     * @OA\Get(
     *     path="/admin/packages/{id}",
     *     tags={"Admin", "Admin - Packages"},
     *     security={{ "bearerAuth": {} }},
     *     summary="Get a package by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Package ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Package details")
     * )
     */
    public function show(Package $package)
    {
        return success($package);
    }

    /**
     * @OA\Put(
     *     path="/admin/packages/{id}",
     *     security={{ "bearerAuth": {} }},
     *     tags={"Admin", "Admin - Packages"},
     *     summary="Update an existing package",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Package ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="name_ar", type="string", description="Name of the package ar "),
     *                 @OA\Property(property="name_en", type="string", description="Name of the package"),
     *                 @OA\Property(property="image", type="string", format="binary", nullable=true, description="Optional image file"),
     *                 @OA\Property(property="features", type="string", description="Comma-separated features"),
     *                 @OA\Property(property="duration", type="integer", description="Duration of the package"),
     *                 @OA\Property(property="old_price", type="number", nullable=true, description="Optional old price"),
     *                 @OA\Property(property="new_price", type="number", description="New price")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=200, description="Package updated successfully")
     * )
     */

    public function update(UpdatePackageRequest $request, Package $package)
    {
        $data = $request->validated();

        if ($data['is_free'] == null) {
            unset($data['is_free']);
        }

        if ($request->hasFile('image')) {
            if ($package->image) {
                if (Storage::exists($package->image))
                    Storage::delete($package->image);
            }
            $data['image'] = $request->file('image')->store('images/packages', 'public');
        }

        if ($request->has('name_ar')) {
            $data['name'] = [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ];
        }

        $package->update($data);
        return success($package);
    }

    /**
     * @OA\Delete(
     *     path="/admin/packages/{id}",
     *     security={{ "bearerAuth": {} }},
     *     tags={"Admin", "Admin - Packages"},
     *     summary="Delete a package by ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Package ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=204, description="Package deleted successfully")
     * )
     */
    public function destroy(Package $package)
    {
        $package->delete();
        return success(['success' => true], 200);
    }
}
