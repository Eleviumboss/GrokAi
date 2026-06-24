.PHONY: up down logs setup seed monitor autopublish-news news-cycle shell pull

up:
	docker compose up -d

pull:
	docker compose pull

down:
	docker compose down

logs:
	docker compose logs -f wordpress

setup:
	docker compose run --rm wpcli core install --url=http://localhost:8088 --title="Grok AI" --admin_user=admin --admin_password=admin --admin_email=admin@example.com --skip-email || true
	docker compose run --rm wpcli plugin install seo-by-rank-math --activate || true
	docker compose run --rm wpcli plugin install polylang --activate || true
	docker compose run --rm wpcli theme activate grokai-seo
	docker compose run --rm wpcli rewrite structure '/%category%/%postname%/' --hard
	docker compose run --rm wpcli option update blogdescription "Grok AI free chat, model guides, comparisons, API, and news"
	docker compose run --rm wpcli option update timezone_string "UTC"
	docker compose run --rm wpcli option update permalink_structure '/%category%/%postname%/'

seed:
	docker compose run --rm wpcli eval-file /scripts/seed-content.php

monitor:
	node scripts/monitor-grokai.mjs

autopublish-news:
	docker compose run --rm wpcli eval-file /scripts/autopublish-news.php

news-cycle: monitor autopublish-news

shell:
	docker compose run --rm wpcli shell
