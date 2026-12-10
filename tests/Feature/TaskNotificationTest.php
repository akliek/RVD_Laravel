<?php

use App\Models\User;
use App\Notifications\TaskPublished;
use Illuminate\Support\Facades\Notification;

test('creating a task notifies its owner', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/tasks', ['description' => 'Write the lab report on queues'])
        ->assertRedirect('/tasks');

    Notification::assertSentTo($user, TaskPublished::class);
});
