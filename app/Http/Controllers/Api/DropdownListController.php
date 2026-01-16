<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DropdownList\CreateDropdownListItemRequest;
use App\Http\Requests\DropdownList\GetDropdownListRequest;
use App\Http\Requests\DropdownList\UpdateDropdownListItemRequest;
use App\Http\Resources\DropdownList\DropdownListResource;
use App\Models\DropdownList;
use App\Models\DropdownListItem;

class DropdownListController extends Controller
{


    /**
     *
     * @OA\Get(
     *     path="/admin/lists/{name}",
     *     summary="Get Dropdown list with its items By list name  ",
     *      @OA\Parameter(
     *         name="name",
     *         in="path",
     *         description="dropdown list name it can be one of theses : jobs,nationalities,countries,cities,socials-statuses,skin-colors,physiques-statuses,religiosity-statuses,educational-levels,financial-statuses,healths-statuses,prayer-statuses,hijab-statuses,smoking-statuses,beard-statuses,employment-statuses,marriage-statuses,monthly-income-ranges",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="dropdown list type in : MALE  , FEMALE , *  ",
     *         required=false,
     *     ),
     *     @OA\Parameter(
     *         name="parent_item_id",
     *         in="query",
     *         description="the id of the parent item for example if there is an item called syria it will be parent for damascus and other syrian cities .",
     *         required=false,
     *     ),
     *    tags={"Admin", "Admin - Lists"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(GetDropdownListRequest $request, $name)
    {
        $dropdownList = DropdownList::with(
            [
                'items' => function ($q) use ($request) {
                    if ($request->type)
                        $q->where('type', $request->type);
                    if ($request->parent_item_id) {
                        $q->where('parent_item_id', $request->parent_item_id);
                    }
                }
            ])
            ->where('name', $name)->first();
        if (!str_contains($request->url(), 'admin')) {
            $dropdownList = DropdownListResource::make($dropdownList);
        }
        return success($dropdownList);
    }


    /**
     * @OA\Get(
     *     path="/admin/lists/{name}/items/{itemId}",
     *     summary="Get Item By id ",
     *      @OA\Parameter(
     *         name="itemId",
     *         in="path",
     *         description="ID of the item to retrieve",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="name",
     *         in="path",
     *         description="dropdown list name it can be one of theses : jobs,nationalities,countries,cities,socials-statuses,skin-colors,physiques-statuses,religiosity-statuses,educational-levels,financial-statuses,healths-statuses,prayer-statuses,hijab-statuses,smoking-statuses,beard-statuses,employment-statuses,marriage-statuses,monthly-income-ranges",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Lists"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function showItem($name, DropdownListItem $item)
    {
        return success($item);
    }


    /**
     * @OA\Post(
     *     path="/admin/lists/{name}",
     *     summary="Create Dropdown list item",
     *      @OA\Parameter(
     *         name="name",
     *         in="path",
     *         description="dropdown list name it can be one of theses : jobs,nationalities,countries,cities,socials-statuses,skin-colors,physiques-statuses,religiosity-statuses,educational-levels,financial-statuses,healths-statuses,prayer-statuses,hijab-statuses,smoking-statuses,beard-statuses,employment-statuses,marriage-statuses,monthly-income-ranges",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Lists"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Create Dropdown list item",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"name_ar", "name_en", "type"},
     *                 @OA\Property(property="name_ar", type="string", example="خيار"),
     *                 @OA\Property(property="name_en", type="string", example="option"),
     *                 @OA\Property(property="type", type="string", example="*",description="it can be * or MALE or FEMALE"),
     *                 @OA\Property(property="parent_item_id", type="string", example="",description="just pass it if the item has a parent item "),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request"),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *         )
     *     )
     * )
     */

    public function storeItem(CreateDropdownListItemRequest $request, $name)
    {
        $dropdownList = DropdownList::where('name', $name)->first();
        $newItem = $dropdownList->items()->create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'type' => $request->type,
            'parent_item_id' => $request->parent_item_id,
        ]);
        return success($newItem, 201);
    }

    /**
     * @OA\Post(
     *     path="/admin/lists/{name}/items/{itemId}",
     *     summary="Update Dropdown list item",
     *      @OA\Parameter(
     *         name="name",
     *         in="path",
     *         description="dropdown list name it can be one of theses : jobs,nationalities,countries,cities,socials-statuses,skin-colors,physiques-statuses,religiosity-statuses,educational-levels,financial-statuses,healths-statuses,prayer-statuses,hijab-statuses,smoking-statuses,beard-statuses,employment-statuses,marriage-statuses,monthly-income-ranges",
     *         required=true,
     *     ),
     *      @OA\Parameter(
     *         name="itemId",
     *         in="path",
     *         description="ID of the item to update",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Lists"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Update Dropdown list item",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"name_ar", "name_en", "type","_method"},
     *                 @OA\Property(property="name_ar", type="string", example="خيار"),
     *                 @OA\Property(property="name_en", type="string", example="option"),
     *                 @OA\Property(property="type", type="string", example="*",description="it can be * or MALE or FEMALE"),
     *                 @OA\Property(property="_method", type="string", example="PUT"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request"),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *         )
     *     )
     * )
     */
    public function updateItem(UpdateDropdownListItemRequest $request, $name, DropdownListItem $item)
    {
        $item->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ],
            'type' => $request->type,
        ]);
        return success($item);
    }

    /**
     * @OA\Delete(
     *     path="/admin/lists/{name}/items/{itemId}",
     *     summary="Delete an item",
     *    tags={"Admin", "Admin - Lists"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="name",
     *         in="path",
     *         description="dropdown list name it can be one of theses : jobs,nationalities,countries,cities,socials-statuses,skin-colors,physiques-statuses,religiosity-statuses,educational-levels,financial-statuses,healths-statuses,prayer-statuses,hijab-statuses,smoking-statuses,beard-statuses,employment-statuses,marriage-statuses,monthly-income-ranges",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="itemId",
     *         in="path",
     *         description="ID of the item to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="item deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="item not found"
     *     )
     * )
     */
    public function deleteItem($name, DropdownListItem $item)
    {
        if (!$item->users()->first())
            $item->delete();
        else
            return error(['لا يمكن حذف العنصر كونه مرتبط بأحد المستخدمين'], 'لا يمكن حذف العنصر كونه مرتبط بأحد المستخدمين', 422);
        return success();
    }

}
