import pytest
from pages.admin_categories_page import AdminCategoriesPage
from pages.login_page import LoginPage

class TestAdminCategories:
    def test_admin_can_access_categories(self, driver, base_url):
        # D'abord se connecter en tant qu'admin (nécessite un user admin en DB)
        # Ceci est un exemple structurel
        login_page = LoginPage(driver, base_url)
        login_page.navigate()
        login_page.login("admin@example.com", "password")
        
        categories_page = AdminCategoriesPage(driver, base_url)
        categories_page.navigate()
        # assert categories_page.get_title() ...
