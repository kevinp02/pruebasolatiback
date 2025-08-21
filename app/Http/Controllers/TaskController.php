<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskCollection;
use App\Models\Task;
use DB;
use Exception;
use Log;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();
        return response()->json(new TaskCollection($tasks), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $message = null;
        $status = null;

        try {
            DB::transaction(function () use ($request) {
                Task::create($request->all());
            }, 3);

            $message = __('Task has been created succesfully');
            $status = 201;
        } catch (Exception $e) {
            Log::info('Error al crear tarea', ['error' => $e]);
            $message = __('An error has ocurred, try it again');
            $status = 500;
        } finally {
            return response()->json(['message' => $message], $status);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $message = null;
        $status = null;
        $task = null;

        try {
            $task = Task::find($id)->toResource();

            if (!$task) {
                $message = __("Task could not be found");
                $status = 404;
                return;
            }

            $status = 200;
            $message = __("Task retrieved succesfully");
        } catch (Exception $e) {
            Log::info("Error al conseguir tarea", ['error' => $e]);
            $message = __("An error has ocurred, try it again");
            $status = 500;
        } finally {
            return response()->json(['task' => $task, 'message' => $message], $status);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(string $id, UpdateTaskRequest $request)
    {
        $message = null;
        $status = null;

        try {
            DB::transaction(function () use ($request, $id) {
                $task = Task::find($id);
                $task->fill($request->all());
                $task->update();
            }, 3);

            $message = __('Task has been updated succesfully');
            $status = 200;
        } catch (Exception $e) {
            Log::info('Error al crear tarea', ['error' => $e]);
            $message = __('An error has ocurred, try it again');
            $status = 500;
        } finally {
            return response()->json(['message' => $message], $status);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $message = null;
        $status = null;

        try {
            DB::transaction(function () use ($id) {
                $task = Task::find($id);
                $task->delete();
            }, 3);

            $message = __('Task has been deleted succesfully');
            $status = 200;
        } catch (Exception $e) {
            Log::info('Error al crear tarea', ['error' => $e]);
            $message = __('An error has ocurred, try it again');
            $status = 500;
        } finally {
            return response()->json(['message' => $message], $status);
        }
    }
}
