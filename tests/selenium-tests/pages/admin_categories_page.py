from selenium.webdriver.common.by import By
from .base_page import BasePage

class AdminCategoriesPage(BasePage):
    CREATE_BUTTON = (By.LINK_TEXT, "Créer une catégorie")
    CATEGORY_LIST = (By.TAG_NAME, "table")

    def __init__(self, driver, base_url):
        super().__init__(driver)
        self.url = f"{base_url}/admin/categories"

    def navigate(self):
        self.open(self.url)
