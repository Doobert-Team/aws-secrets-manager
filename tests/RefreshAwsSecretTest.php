<?php

namespace Doobert\AWSSecretsManager\Tests;

use Doobert\AWSSecretsManager\AWSSecretsManagerService;
use Doobert\AWSSecretsManager\Console\RefreshAwsSecret;
use PHPUnit\Framework\TestCase;

class RefreshAwsSecretTest extends TestCase
{
    protected function tearDown(): void
    {
        $GLOBALS['__test_config'] = [];
    }

    private function runCommand(AWSSecretsManagerService $service): int
    {
        $command = $this->getMockBuilder(RefreshAwsSecret::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['info', 'error', 'line'])
            ->getMock();

        return $command->handle($service);
    }

    public function test_succeeds_without_calling_aws_when_disabled()
    {
        config(['aws-secrets-manager.enabled' => false]);
        $service = $this->createMock(AWSSecretsManagerService::class);
        $service->expects($this->never())->method('refreshSecret');

        $this->assertSame(0, $this->runCommand($service));
    }

    public function test_still_fails_when_enabled_and_aws_gives_nothing()
    {
        $service = $this->createMock(AWSSecretsManagerService::class);
        $service->method('refreshSecret')->willReturn(null);

        $this->assertSame(1, $this->runCommand($service));
    }
}
