from selenium.webdriver.common.by import By
from .base_page import BasePage

class AdminEventsPage(BasePage):
    CREATE_BUTTON = (By.LINK_TEXT, "Créer un événement")
    
    def __init__(self, driver, base_url):
        super().__init__(driver)
        self.url = f"{base_url}/admin/events"

    def navigate(self):
        self.open(self.url)
