<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class ApplicationController extends Controller
{
 /**
 * @OA\Post(
 *     path="/api/jobs/{jobId}/apply",
 *     summary="Apply to a job offer",
 *     description="Candidates can submit a cover letter to apply for a job.",
 *     tags={"Applications"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="jobId",
 *         in="path",
 *         required=true,
 *         description="ID of the job to apply for",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"cover_letter"},
 *             @OA\Property(property="cover_letter", type="string", example="I am excited to apply for this role...")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Application submitted successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Application submitted"),
 *             @OA\Property(property="application", type="object")
 *         )
 *     ),
 *     @OA\Response(response=403, description="Unauthorized"),
 *     @OA\Response(response=422, description="Validation error")
 * )
 */


  public function store(Request $request, $jobId)
 {
    if (!$request->user()->hasRole('candidate')) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $request->validate([
        'cover_letter' => 'required|string'
    ]);

    $application = Application::create([
        'job_id' => $jobId,
        'candidate_id' => $request->user()->id,
        'cover_letter' => $request->cover_letter
    ]);

    return response()->json(['message' => 'Application submitted', 'application' => $application], 201);
 }

}
