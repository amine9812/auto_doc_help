FROM python:3.11-slim

WORKDIR /app

COPY requirements.txt /app/requirements.txt
RUN pip install --no-cache-dir -r requirements.txt

COPY . /app/worker

WORKDIR /app

CMD ["uvicorn", "worker.main:app", "--host", "0.0.0.0", "--port", "8001"]
