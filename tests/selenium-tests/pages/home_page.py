from selenium.webdriver.common.by import By
from .base_page import BasePage

class HomePage(BasePage):
    EVENT_CARDS = (By.CLASS_NAME, "event-card") # À adapter selon votre CSS
    LOGIN_LINK = (By.LINK_TEXT, "Log in")
    REGISTER_LINK = (By.LINK_TEXT, "Register")

    def __init__(self, driver, base_url):
        super().__init__(driver)
        self.url = base_url

    def navigate(self):
        self.open(self.url)

    def go_to_login(self):
        self.click(self.LOGIN_LINK)
