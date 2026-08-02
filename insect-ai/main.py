from fastapi import FastAPI
from pydantic import BaseModel
import random

app = FastAPI()


class AnalyzeRequest(BaseModel):
    file_path: str


@app.post("/analyze")
def analyze(request: AnalyzeRequest):
    # Stub: returns a random detection for testing
    detection = random.choice(["overheat", "smoke", "intrusion", "none", "none", "none"])
    return {
        "detection": detection,
        "confidence": round(random.uniform(0.7, 0.99), 2) if detection != "none" else round(random.uniform(0.0, 0.3), 2),
        "model": "stub-v1",
        "file_path": request.file_path,
    }


@app.get("/health")
def health():
    return {"status": "ok"}