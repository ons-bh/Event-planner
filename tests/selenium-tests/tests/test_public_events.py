import pytest
from pages.home_page import HomePage

class TestPublicEvents:
    def test_homepage_loads(self, driver, base_url):
        home_page = HomePage(driver, base_url)
        home_page.navigate()
        assert "Event Planner" in driver.title or "Laravel" in driver.title
