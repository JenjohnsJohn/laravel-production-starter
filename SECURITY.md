# Security

Use the Security tab for private reporting when enabled, or request a private channel from the maintainer. Include the affected commit, runtime and a minimal synthetic example. Remove credentials, customer data and logs with identifiers.

## Deployment boundaries

This is a Laravel HTTP component. Supply a bounded probe with a short timeout and keep the route internal. Report exceptions separately through a redacting logger.
