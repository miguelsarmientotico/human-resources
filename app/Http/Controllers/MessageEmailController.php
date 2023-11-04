<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageEmailRequest;
use App\Http\Requests\UpdateMessageEmailRequest;
use App\Models\MessageEmail;

class MessageEmailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreMessageEmailRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMessageEmailRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MessageEmail  $messageEmail
     * @return \Illuminate\Http\Response
     */
    public function show(MessageEmail $messageEmail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MessageEmail  $messageEmail
     * @return \Illuminate\Http\Response
     */
    public function edit(MessageEmail $messageEmail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateMessageEmailRequest  $request
     * @param  \App\Models\MessageEmail  $messageEmail
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMessageEmailRequest $request, MessageEmail $messageEmail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MessageEmail  $messageEmail
     * @return \Illuminate\Http\Response
     */
    public function destroy(MessageEmail $messageEmail)
    {
        //
    }
}
