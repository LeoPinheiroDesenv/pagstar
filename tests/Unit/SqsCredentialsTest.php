<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Aws\Sqs\SqsClient;

class SqsCredentialsTest extends TestCase
{
    /** @test */
    public function it_can_connect_to_sqs()
    {
        $client = new SqsClient([
            'credentials' => [
                'key' =>  config('queue.connections.sqs.key'),
                'secret' =>  config('queue.connections.sqs.secret')
            ],
            'region' => config('queue.connections.sqs.region'),
        ]);

        $result = $client->sendMessage([
            'QueueUrl' => config('queue.connections.sqs.prefix'). '/' . config('queue.connections.sqs.queue'),
            'MessageBody' => 'Test Message',
        ]);
        if($result){
            $this->assertEquals(200, $result['@metadata']['statusCode'], 'Failed to send message to SQS');
        }
    }
}
