<?php

/*
 *
 * __  __    _         _   _       ____
 * \ \/ /   / \  _   _| |_| |__   / ___|  ___ ___  _ __   ___
 *  \  /   / _ \| | | | __| '_ \  \___ \ / __/ _ \| '_ \ / _ \
 *  /  \  / ___ \ |_| | |_| | | |  ___) | (_| (_) | |_) |  __/
 * /_/\_\/_/   \_\__,_|\__|_| |_| |____/ \___\___/| .__/ \___|
 *                                                |_|
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\EconomyAPI;

use ChernegaSergiy\XAuth\Presentation\Scope\ScopePlugin;
use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;
use onebone\economyapi\EconomyAPI;

use function is_bool;
use function number_format;

final class Main extends ScopePlugin {

    protected function getDefaultScopes(): array {
        return [
            "economy" => "economy",
            "balance" => "economy:balance",
        ];
    }

    protected function resolveScopes(FetchScopesEvent $event): void {
        $economy = EconomyAPI::getInstance();
        $money = $economy->myMoney($event->getPlayer() ?? $event->getUsername());

        if (is_bool($money)) {
            return;
        }

        $balance = (float) $money;

        if ($this->scopes->isRequested($event, "economy")) {
            $unit = $economy->getMonetaryUnit();
            $this->scopes->set($event, "economy", [
                "balance" => $balance,
                "currency" => $unit,
                "formatted" => $unit . number_format($balance, 2),
            ]);
        }

        $this->scopes->set($event, "balance", $balance);
    }
}
