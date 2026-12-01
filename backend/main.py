from fastapi import FastAPI
from sqlalchemy import text
from database import engine

app = FastAPI(
    title="Sistem Kedai Karo API",
    description="Backend API Sistem Kedai Karo",
    version="1.0.0"
)

@app.get("/")
def home():
    return {
        "message": "Backend Sistem Kedai Karo berhasil dijalankan"
    }

@app.get("/database-test")
def database_test():
    with engine.connect() as connection:
        connection.execute(text("SELECT 1"))

    return {
        "message": "Koneksi MySQL berhasil"
    }