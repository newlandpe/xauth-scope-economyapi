<?php

/*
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
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\EconomyAPI;

use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;
use onebone\economyapi\EconomyAPI;
use pocketmine\event\Listener;

use function is_bool;
use function number_format;

final class ScopeListener implements Listener {

    public function __construct(
        private readonly ScopeConfig $config,
    ) {}

    public function onFetchScopes(FetchScopesEvent $event): void {
        $wantEconomy = $this->config->economyEnabled && $event->hasRequestedScope($this->config->economyScope);
        $wantBalance = $this->config->balanceEnabled && $event->hasRequestedScope($this->config->balanceScope);

        if (!$wantEconomy && !$wantBalance) {
            return;
        }

        $economy = EconomyAPI::getInstance();
        $target = $event->getPlayer() ?? $event->getUsername();
        $money = $economy->myMoney($target);

        if (is_bool($money)) {
            return;
        }

        $balance = (float) $money;

        if ($wantEconomy) {
            $unit = $economy->getMonetaryUnit();
            $event->setScopeValue($this->config->economyScope, [
                "balance" => $balance,
                "currency" => $unit,
                "formatted" => $unit . number_format($balance, 2),
            ]);
        }

        if ($wantBalance) {
            $event->setScopeValue($this->config->balanceScope, $balance);
        }
    }
}
