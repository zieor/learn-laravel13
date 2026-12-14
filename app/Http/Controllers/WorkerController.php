<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkerRequest;
use App\Http\Requests\UpdateWorkerRequest;
use App\Http\Resources\WorkerResource;
use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return WorkerResource::collection(Worker::all());

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWorkerRequest $request)
    {
        //
        $worker = Worker::create($request->all());
        return response()->json( WorkerResource::make($worker),201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Worker $worker)
    {
        //
        return WorkerResource::make($worker);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWorkerRequest $request, Worker $worker)
    {
        //
        $worker->update($request->all());
        return WorkerResource::make($worker);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Worker $worker)
    {
        //
        $worker->delete();
        return response()->json(null,204);
    }
}
