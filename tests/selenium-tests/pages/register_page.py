from selenium.webdriver.common.by import By
from .base_page import BasePage

class RegisterPage(BasePage):
    NAME_INPUT = (By.NAME, "name")
    EMAIL_INPUT = (By.NAME, "email")
    PASSWORD_INPUT = (By.NAME, "password")
    PASSWORD_CONFIRM_INPUT = (By.NAME, "password_confirmation")
    REGISTER_BUTTON = (By.XPATH, "//button[contains(text(), 'Register') or contains(text(), 'S\'inscrire')]")

    def __init__(self, driver, base_url):
        super().__init__(driver)
        self.url = f"{base_url}/register"

    def navigate(self):
        self.open(self.url)

    def register(self, name, email, password):
        self.enter_text(self.NAME_INPUT, name)
        self.enter_text(self.EMAIL_INPUT, email)
        self.enter_text(self.PASSWORD_INPUT, password)
        self.enter_text(self.PASSWORD_CONFIRM_INPUT, password)
        self.click(self.REGISTER_BUTTON)
