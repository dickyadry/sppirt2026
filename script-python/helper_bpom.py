import os
import requests
from dotenv import load_dotenv

load_dotenv()

def pom_login():
    base_url = os.getenv("POM_ENDPOINT")
    url = f"{base_url}/api/auth/login?meta=total_count"

    payload = {
        "email": os.getenv("POM_EMAIL"),
        "password": os.getenv("POM_PASS")
    }

    try:
        response = requests.post(url, json=payload, headers={
            "Content-Type": "application/json",
            "Accept": "application/json"
        })
        response.raise_for_status()
        return response.json()
    except Exception as e:
        return {"status": False, "error": str(e)}


def pom_get_data(token, path):
    base_url = os.getenv("POM_ENDPOINT")
    url = f"{base_url}/api/items/{path}?limit=100000000000"

    try:
        response = requests.get(url, headers={
            "X-API-Key": os.getenv("POM_API_KEY"),
            "X-Referer": os.getenv("POM_REFERER"),
            "Authorization": f"Bearer {token}",
            "Accept": "application/json"
        })
        response.raise_for_status()
        return response.json()
    except Exception as e:
        return {"status": False, "error": str(e)}
