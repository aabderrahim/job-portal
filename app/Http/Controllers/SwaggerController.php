<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SwaggerController extends Controller
{
  


    /**
     * @OA\Get(
     *      path="/api/documentation-check",
     *      operationId="documentationCheck",
     *      tags={"Documentation"},
     *      summary="Verify Swagger configuration",
     *      @OA\Response(
     *          response=200,
     *          description="Swagger is configured correctly"
     *      )
     * )
     */
  

 

 

 /**
 * @OA\Post(
 *     path="/api/refresh",
 *     summary="Refresh JWT token",
 *     tags={"Auth"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(response=200, description="Token refreshed"),
 *     @OA\Response(response=401, description="Unauthenticated")
 * )
 */

 /**
 * @OA\Get(
 *     path="/api/me",
 *     summary="Get authenticated user",
 *     tags={"Auth"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(response=200, description="User info"),
 *     @OA\Response(response=401, description="Unauthenticated")
 * )
 */
    public function check()
    {
        return response()->json(['message' => 'Swagger is working correctly']);
    }
}
