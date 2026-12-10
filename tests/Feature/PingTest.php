<?php

test('the ping page returns the application name', function () {
    $response = $this->get('/ping');

    $response->assertOk();
    $response->assertSee('Tasks App');
});
