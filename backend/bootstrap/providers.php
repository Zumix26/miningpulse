<?php

declare(strict_types=1);
use Infrastructure\Providers\AppServiceProvider;
use Infrastructure\Providers\DomainServiceProvider;
use Infrastructure\Providers\EventServiceProvider;

return [
    AppServiceProvider::class,
    DomainServiceProvider::class,
    EventServiceProvider::class,
    'LaravelDoctrine\ORM\DoctrineServiceProvider',
];
