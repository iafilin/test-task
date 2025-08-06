<?php

namespace App\Http\Controllers;

use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

/**
 * @OA\Tag(
 *     name="Activity",
 *     description="API Endpoints for Activity logging"
 * )
 */
class ActivityController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/activities",
     *     summary="Get all activities",
     *     tags={"Activity"},
     *     @OA\Parameter(
     *         name="log_name",
     *         in="query",
     *         description="Filter by log name (user, post, comment)",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="subject_type",
     *         in="query",
     *         description="Filter by subject type",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="event",
     *         in="query",
     *         description="Filter by event (created, updated, deleted)",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of activities",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Activities retrieved successfully"),
     *             @OA\Property(property="data", type="array", @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="log_name", type="string", example="user"),
     *                 @OA\Property(property="description", type="string", example="created"),
     *                 @OA\Property(property="subject_type", type="string", example="App\\Models\\User"),
     *                 @OA\Property(property="subject_id", type="integer", example=1),
     *                 @OA\Property(property="causer_type", type="string", example="App\\Models\\User"),
     *                 @OA\Property(property="causer_id", type="integer", example=1),
     *                 @OA\Property(property="properties", type="object"),
     *                 @OA\Property(property="created_at", type="string", format="date-time")
     *             ))
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Activity::query();

        if ($request->has('log_name')) {
            $query->where('log_name', $request->log_name);
        }

        if ($request->has('subject_type')) {
            $query->where('subject_type', $request->subject_type);
        }

        if ($request->has('event')) {
            $query->where('description', $request->event);
        }

        $activities = $query->with(['subject', 'causer'])->latest()->paginate(20);

        return ApiResponse::collection($activities, 'Activities retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/activities/{id}",
     *     summary="Get a specific activity",
     *     tags={"Activity"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Activity details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Activity retrieved successfully"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function show(string $id)
    {
        $activity = Activity::with(['subject', 'causer'])->findOrFail($id);
        
        return ApiResponse::success($activity, 'Activity retrieved successfully');
    }

    /**
     * @OA\Get(
     *     path="/api/activities/user/{userId}",
     *     summary="Get activities for a specific user",
     *     tags={"Activity"},
     *     @OA\Parameter(
     *         name="userId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User activities",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="User activities retrieved successfully"),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     */
    public function userActivities(string $userId)
    {
        $activities = Activity::where('causer_id', $userId)
            ->where('causer_type', 'App\\Models\\User')
            ->with(['subject', 'causer'])
            ->latest()
            ->paginate(20);

        return ApiResponse::collection($activities, 'User activities retrieved successfully');
    }
} 