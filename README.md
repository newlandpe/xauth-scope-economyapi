<img src=".github/logo.png" align="right" width="128" alt="XAuth logo">

# XAuthEconomyAPI

[![Build](https://github.com/newlandpe/xauth-scope-economyapi/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/xauth-scope-economyapi/actions/workflows/build.yml)

A PocketMine-MP 5 bridge plugin that exposes [EconomyAPI](https://github.com/ACM-PocketMine-MP/EconomyAPI) player balances to [xauthd](https://github.com/newlandpe/xauthd) OAuth2 `GET /user` responses through the [XAuth](https://github.com/newlandpe/xauth-pmmp) Plugin Scope Provider API (`FetchScopesEvent`).

Supports both online and offline players synchronously via `EconomyAPI::getInstance()->myMoney()`.

## Requirements

- PocketMine-MP API `5.0.0` (including Axolotl-PM)
- [XAuth](https://github.com/newlandpe/xauth-pmmp) (`FetchScopesEvent`)
- [EconomyAPI](https://github.com/ACM-PocketMine-MP/EconomyAPI) (PM5)

## Supported Scopes

| Config Key | Default Scope | Type | Description |
| --- | --- | --- | --- |
| `economy` | `economy` | `object` | Object containing `balance` (`float`), `currency` (`string`), and `formatted` (`string`). |
| `balance` | `economy:balance` | `float` | Player balance as a floating-point number. |

If the player does not have an EconomyAPI account, the requested scopes are omitted.

## Configuration

`plugin_data/XAuthEconomyAPI/config.yml`:

```yaml
# Configure which OAuth2 scopes are exposed by XAuthEconomyAPI.
scopes:
  economy:
    enabled: true
    name: "economy"
  balance:
    enabled: true
    name: "economy:balance"
```

## Installation

Install the EconomyAPI scope extension on your server by following these steps:

1. Ensure `XAuth` and `EconomyAPI` are installed on your server.
2. Place `XAuthEconomyAPI.phar` into your `plugins/` directory.
3. Restart the server and adjust `plugin_data/XAuthEconomyAPI/config.yml` if needed.
4. Register the matching scope names in your `xauthd` OAuth2 client configuration.

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
