from selenium.webdriver.common.by import By
from .base_page import BasePage

class EventDetailsPage(BasePage):
    REGISTER_BUTTON = (By.XPATH, "//button[contains(text(), 'S\'inscrire')]")
    TITLE = (By.TAG_NAME, "h1")

    def register_for_event(self):
        self.click(self.REGISTER_BUTTON)
