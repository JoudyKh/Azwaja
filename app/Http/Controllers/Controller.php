<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *     title="Qiran Book Apis ",
 *     version="1.0.0",
 *     @OA\Contact(
 *         name="Yosof Bayan",
 *         url="https://wa.me/+963967213544",
 *         email="yosofbayan75@gmail.com"
 *     ),
 * )
 * @OA\Server(
 *     url="http://127.0.0.1:8000/api/v1",
 *     description="local Base URL"
 * )
 * @OA\Server(
 *     url="https://backend.qiranbook.com/api/v1",
 *     description="Develop Base URL"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer"
 * )
 * @OA\Components(
 *         @OA\Header(
 *             header="Accept",
 *     description="Header indicating the expected response format. Should be set to 'application/json'.",
 *     required=true,
 *     @OA\Schema(type="string", default="application/json"),
 *
 *         ),
 *
 *     )
 *
 * //App Apis docs
 * //DropdownListController
 * @OA\Get(
 *     path="/lists/{name}",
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
 *         required=true,
 *     ),
 *     @OA\Parameter(
 *         name="parent_item_id",
 *         in="query",
 *         description="the id of the parent item for example if there is an item called syria it will be parent for damascus and other syrian cities .",
 *         required=false,
 *     ),
 *    tags={"App", "App - Lists"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 *
 * //AuthController
 *
 * /**
 * @OA\Get(
 *     path="/check/auth",
 *     summary="Check Auth",
 *    tags={"App", "App - Auth"},
 *    security={{ "bearerAuth": {} }},
 *     @OA\Response(
 *         response=200,
 *         description="successfully Changed password",
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid"),
 *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
 *         )
 *     )
 * )
 *
 *
 * @OA\Post(
 *     path="/reset-password",
 *     summary="Reset password",
 *    tags={"App", "App - Auth"},
 *    security={{ "bearerAuth": {} }},
 *     @OA\RequestBody(
 *         required=true,
 *         description="Reset password",
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 @OA\Property(property="password", type="string", example="12345678"),
 *                 @OA\Property(property="password_confirmation", type="string", example="12345678"),
 *                 @OA\Property(property="verification_code", type="string", example="1234"),
 *                 @OA\Property(property="email", type="string", example="yosofbayan75@gmail.com"),
 *             )
 *         ),
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="successfully Changed password",
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid"),
 *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
 *         )
 *     )
 * )
 *
 *
 *
 *
 *
 * @OA\Post(
 *     path="/change-password",
 *     summary="Change password",
 *    tags={"App", "App - Auth"},
 *    security={{ "bearerAuth": {} }},
 *     @OA\RequestBody(
 *         required=true,
 *         description="Change password",
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 @OA\Property(property="old_password", type="string", example="12345678"),
 *                 @OA\Property(property="password", type="string", example="password"),
 *                 @OA\Property(property="password_confirmation", type="string", example="password"),
 *             ),
 *         ),
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="successfully Changed password",
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid"),
 *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
 *         )
 *     )
 * )
 *
 *
 *
 *
 *
 * @OA\Post(
 *     path="/logout",
 *     summary="App Logout",
 *    tags={"App", "App - Auth"},
 *    security={{ "bearerAuth": {} }},
 *     @OA\Response(
 *         response=200,
 *         description="successfully logged out",
 *     ),
 * )
 *
 *
 *
 *
 * @OA\Post(
 *     path="/send/verification-code",
 *     summary="send verification code for reset password or activate account",
 *    tags={"App", "App - Auth"},
 *    security={{ "bearerAuth": {} }},
 *     @OA\RequestBody(
 *         required=false,
 *         description="send verification-code",
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 @OA\Property(property="email", type="string", example="yosofbayan75@gmail.com"),
 *             ),
 *         ),
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="successfully sent",
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid"),
 *             @OA\Property(property="errors", type="object", example={"email": {"The email field is required."}})
 *         )
 *     )
 * )
 *
 *
 *
 *
 *
 * @OA\Post(
 *     path="/check/verification-code",
 *     summary="check verification-code ( only check in reset password , check and activate at the same time in the active account 'auth mode')",
 *    tags={"App", "App - Auth"},
 *    security={{ "bearerAuth": {} }},
 *     @OA\RequestBody(
 *         required=true,
 *         description="Check verification-code",
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 @OA\Property(property="verification_code", type="string", example="1234"),
 *                 @OA\Property(property="email", type="string", example="yosofbayan75@gmail.com"),
 *             ),
 *         ),
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="oK",
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid"),
 *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
 *         )
 *     )
 * )
 *
 *
 *
 *
 *
 *
 * //UserController
 *
 * @OA\Get(
 *    path="/input/lists",
 *    summary="Get User input lists ",
 *    tags={"App", "App - Lists"},
 *      security={{ "bearerAuth": {} }},
 *      @OA\Parameter(
 *         name="type",
 *         in="query",
 *         description="pass it as MALE OR FEMALE (don't pass it to get all )",
 *         required=false,
 *     ),
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 *
 *
 *
 *
 * @OA\Get(
 *     path="/users",
 *    summary="Get a list of users",
 *    @OA\Parameter(
 *     name="gender",
 *     in="query",
 *     description="in guest mode only in MALE OR FEMALE",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *     @OA\Parameter(
 *     name="sort_by",
 *     in="query",
 *     description="Sort by attribute",
 *     required=false,
 *     @OA\Schema(
 *         type="string",
 *         enum={"age", "last_active_at", "created_at"}
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="nationality_id",
 *     in="query",
 *     description="Nationality ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="country_id",
 *     in="query",
 *     description="Country ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="city_id",
 *     in="query",
 *     description="City ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="marriage_status_id",
 *     in="query",
 *     description="Marriage Status ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="social_status_id",
 *     in="query",
 *     description="Social Status ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="age",
 *     in="query",
 *     description="Age",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="age_more_than",
 *     in="query",
 *     description="Age more than",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="age_less_than",
 *     in="query",
 *     description="Age less than",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *  @OA\Parameter(
 *     name="weight_more_than",
 *     in="query",
 *     description="Weight more than",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="weight_less_than",
 *     in="query",
 *     description="Weight less than",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="height_more_than",
 *     in="query",
 *     description="Height more than",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="height_less_than",
 *     in="query",
 *     description="Height less than",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="skin_color_id",
 *     in="query",
 *     description="Skin Color ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="children",
 *     in="query",
 *     description="Children",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="physique_status_id",
 *     in="query",
 *     description="Physique Status ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="educational_level_id",
 *     in="query",
 *     description="Educational Level ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="financial_status_id",
 *     in="query",
 *     description="Financial Status ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="health_status_id",
 *     in="query",
 *     description="Health Status ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="religiosity_status_id",
 *     in="query",
 *     description="Religiosity Status ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="hijab_status_id",
 *     in="query",
 *     description="Hijab Status ID(s) as comma seprated ",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *
 * @OA\Parameter(
 *     name="category",
 *     in="query",
 *     description="Category",
 *     required=false,
 *     @OA\Schema(
 *         type="string"
 *     )
 * ),
 *    tags={"App", "App - Home"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 *
 *
 * @OA\Get(
 *    path="/users/show/{id}",
 *    summary="Get User By id ",
 *      @OA\Parameter(
 *         name="id",
 *         in="path",
 *         description="ID of the user to retrieve",
 *         required=true,
 *
 *     ),
 *     security={{ "bearerAuth": {} }},
 *    tags={"App", "App - Users"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 *
 * //BlogSectionController
 *
 *
 *
 *
 * @OA\Get(
 *     path="/blog/sections",
 *    summary="Get a list of blog sections",
 *    tags={"App", "App - BlogSections"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 * //BlogPostController
 *
 * @OA\Get (
 *    path="/blog/sections/{sectionId}/posts",
 *    summary="Get a list of blog posts",
 *    @OA\Parameter(
 *         name="sectionId",
 *         in="path",
 *         description="ID of the BlogSection ",
 *         required=true,
 *     ),
 *    tags={"App", "App - BlogSections - Posts"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 * @OA\Get(
 *    path="/blog/sections/{sectionId}/posts/{postId}",
 *     summary="Get BlogPost By id ",
 *      @OA\Parameter(
 *         name="sectionId",
 *         in="path",
 *         description="ID of the BlogSection ",
 *         required=true,
 *     ),
 *     @OA\Parameter(
 *         name="postId",
 *         in="path",
 *         description="ID of the Post to retrieve",
 *         required=true,
 *     ),
 *    tags={"App", "App - BlogSections - Posts"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 * //FaqsSectionController
 *
 *
 * @OA\Get (
 *    path="/faqs-sections",
 *    summary="Get a list of faqs sections",
 *    @OA\Parameter(
 *         name="type",
 *         in="query",
 *         description="type =  FAQS or HELP_CENTER ",
 *         required=true,
 *     ),
 *    tags={"App", "App - FaqsSections"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 * @OA\Get(
 *     path="/faqs-sections/{id}",
 *     summary="Get FaqsSection By id ",
 *      @OA\Parameter(
 *         name="id",
 *         in="path",
 *         description="ID of the FaqsSection to retrieve",
 *         required=true,
 *     ),
 *    tags={"App", "App - FaqsSections"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 * //FaqsController
 *
 * @OA\Get (
 *    path="/faqs-sections/{sectionId}/faqs",
 *    summary="Get a list of faqs sections",
 *     @OA\Parameter(
 *         name="sectionId",
 *         in="path",
 *         description="ID of the FaqsSection to retrieve its faqs",
 *         required=true,
 *     ),
 *    tags={"App", "App - FaqsSections - FAQS"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *
 *
 * /**
 *
 * @OA\Get(
 *     path="/faqs-sections/{sectionId}/faqs/{faqId}",
 *     summary="Get Faq By id ",
 *     @OA\Parameter(
 *         name="sectionId",
 *         in="path",
 *         description="ID of the FaqsSection to retrieve its faqs",
 *         required=true,
 *     ),
 *     @OA\Parameter(
 *         name="faqId",
 *         in="path",
 *         description="ID of the Faq to retrieve",
 *         required=true,
 *     ),
 *    tags={"App", "App - FaqsSections - FAQS"},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 *
 *
 *  //NotificationController
 * @OA\Get(
 *     path="/notifications",
 *     summary="Notifications list ",
 *    tags={"App", "App - Notifications"},
 *    security={{ "bearerAuth": {} }},
 *    @OA\Response(response=200, description="Successful operation"),
 * )
 *
 *
 *
 * //AppInfoController
 *
 * @OA\Get (
 *    path="admin/info/all",
 *    summary="Get a list of Application info ",
 *    tags={"Admin", "Admin - Info"},
 *    security={{ "bearerAuth": {} }},
 *     @OA\Response(response=200, description="Successful operation"),
 *     @OA\Response(response=400, description="Invalid request")
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
