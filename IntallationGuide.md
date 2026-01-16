1- to set the swagger :
composer require "darkaonline/l5-swagger"
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"

add this to Controller.php and change the title and servers .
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
*  @OA\Server(
*     url="https://k-book.icrcompany.net/api/v1",
*     description="Develop Base URL"
* )
* @OA\SecurityScheme(
*     securityScheme="bearerAuth",
*     type="http",
*     scheme="bearer"
* )
*
*/
php artisan l5-swagger:generate
