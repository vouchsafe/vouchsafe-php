# Makefile (repo root)

SPEC_URL=https://app.vouchsafe.id/openapi/swagger.json
SPEC_FILE=open-api.json
SPEC_V2_URL=https://app.vouchsafe.id/openapi/swagger-v2.json
SPEC_V2_FILE=open-api-v2.json

generate:
	curl -fsSL "$(SPEC_URL)" -o "$(SPEC_FILE)"
	curl -fsSL "$(SPEC_V2_URL)" -o "$(SPEC_V2_FILE)"
	vendor/bin/jane-openapi generate
	vendor/bin/jane-openapi generate --config-file=.jane-openapi-v2
	php scripts/generate-resources.php $(SPEC_V2_FILE) src/openapi-v2/src 'Vouchsafe\OpenAPI\V2'
	composer dump-autoload
	@echo "✅ Regenerated into src/openapi and src/openapi-v2"
