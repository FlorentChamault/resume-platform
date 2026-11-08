.PHONY: install dev down logs lint package

install:
	./install.sh

dev:
	docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build

down:
	docker compose down

logs:
	docker compose logs -f

lint:
	find src bin -name '*.php' -not -path '*/vendor/*' -print0 | \
		xargs -0 -n1 -P4 docker run --rm -v "$(CURDIR):/app:ro" -w /app php:8.2-cli php -l >/dev/null

package:
	@test -n "$(VERSION)" || (echo "usage: make package VERSION=1.0.0" && exit 1)
	scripts/package.sh $(VERSION)
