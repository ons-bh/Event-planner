from selenium.webdriver.common.by import By
from .base_page import BasePage

class AdminCategoriesEditPage(BasePage):
    NAME_INPUT = (By.NAME, "name")
    SUBMIT_BUTTON = (By.XPATH, "//button[@type='submit']")

    def update_category(self, new_name):
        self.enter_text(self.NAME_INPUT, new_name)
        self.click(self.SUBMIT_BUTTON)
