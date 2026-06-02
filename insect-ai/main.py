from fastapi import FastAPI
from pydantic import BaseModel
import random

app = FastAPI()


class AnalyzeRequest(BaseModel):
    file_path: str


@app.post("/analyze")
def analyze(request: AnalyzeRequest):
    # Stub: returns random insect count for testing
    return {
        "insect_count": random.randint(0, 10),
        "confidence": round(random.uniform(0.7, 0.99), 2),
        "model": "stub-v1",
        "file_path": request.file_path,
    }


@app.get("/health")
def health():
    return {"status": "ok"}