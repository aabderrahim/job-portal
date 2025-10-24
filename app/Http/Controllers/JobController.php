<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;


class JobController extends Controller
{
 /**
 * @OA\Post(
 *     path="/api/jobs",
 *     security={{"bearerAuth":{}}},
 *     tags={"Jobs"},
 *     summary="Create a new job posting",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"title", "description", "location", "salary"},
 *             @OA\Property(property="title", type="string", example="Software Engineer"),
 *             @OA\Property(property="description", type="string", example="Job description here"),
 *             @OA\Property(property="location", type="string", example="New York, NY"),
 *             @OA\Property(property="salary", type="number", format="float", example=75000)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Job created successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Job created"),
 *             @OA\Property(
 *                 property="job",
 *                 type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="title", type="string", example="Software Engineer"),
 *                 @OA\Property(property="description", type="string", example="Job description here"),
 *                 @OA\Property(property="location", type="string", example="New York, NY"),
 *                 @OA\Property(property="salary", type="number", format="float", example=75000),
 *                 @OA\Property(property="employer_id", type="integer", example=2),
 *                 @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-23T15:45:00Z")
 *             )
 *         )
 *     ),
 *     @OA\Response(response=400, description="Validation error"),
 *     @OA\Response(response=403, description="Unauthorized")
 * )
 */

  public function store(Request $request)
 {
    if (!$request->user()->hasRole('employer')) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $request->validate([
        'title' => 'required|string',
        'description' => 'required|string',
        'location' => 'required|string',
        'salary' => 'required|numeric'
    ]);

    $job = Job::create([
        'title' => $request->title,
        'description' => $request->description,
        'location' => $request->location,
        'salary' => $request->salary,
        'employer_id' => $request->user()->id
    ]);

    return response()->json(['message' => 'Job created', 'job' => $job], 201);
 }

  public function update(Request $request, $id)
 {
    $job = Job::findOrFail($id);

    if ($job->employer_id !== $request->user()->id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $job->update($request->only(['title', 'description', 'location', 'salary']));

    return response()->json(['message' => 'Job updated', 'job' => $job]);
 }

}
