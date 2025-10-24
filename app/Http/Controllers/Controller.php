<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    /**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Job Portal API",
 *      description="Basic API documentation for your Job Portal project",
 * )
 */
 /**
 * @OA\SecurityScheme(
 *     type="http",
 *     description="Use Bearer token from login",
 *     name="Authorization",
 *     in="header",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     securityScheme="bearerAuth"
 * )
 */

 /**
 * @OA\Get(
 *      path="/api/test",
 *      tags={"Test"},
 *      summary="Test the Swagger setup",
 *      @OA\Response(
 *          response=200,
 *          description="Swagger is working correctly"
 *      )
 * )
 */

 /**
 * @OA\Get(
 *     path="/api/jobs",
 *     security={{"bearerAuth":{}}},
 *     tags={"Jobs"},
 *     summary="Get all jobs"
 * )
 */

    use AuthorizesRequests, ValidatesRequests;





}
