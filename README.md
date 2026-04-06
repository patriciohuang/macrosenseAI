# MacroSenseAI

An AI-powered nutrition tracker that analyzes food photos and estimates macronutrients using a local AI model.

## Tech Stack
- **Frontend**: Vue 3, Vite, Tailwind CSS, Pinia, Vue Router
- **Backend**: PHP 8, MariaDB, Nginx, Docker
- **AI**: Ollama + LLaVA 13B (runs locally on your machine)

## Prerequisites
- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- [Git](https://git-scm.com/)
- [Ollama](https://ollama.com/download)

## Setup

### 1. Install Ollama & Pull the AI Model
Download and install Ollama for your OS from https://ollama.com/download

| OS | Notes |
|---|---|
| **Windows** | Run the installer — Ollama starts automatically as a background service |
| **macOS** | Run the installer, copy to Applications, and then run Ollama from the Applications folder, or install via `brew install ollama` then run `ollama serve` |
| **Linux** | `curl -fsSL https://ollama.com/install.sh \| sh`, then run `ollama serve` |

Then pull the AI model (~8GB):
```bash
ollama pull llava:13b
```

### 2. Clone the Repository
```bash
git clone https://github.com/patriciohuang/macrosenseAI.git
cd macrosenseAI
```

### 3. Start the Application
```bash
cd backend
docker compose up --build
```

The first build takes a few minutes. The database schema is created automatically on first startup.

### 3.5 (Optional) Verify Ollama is Running
```bash
ollama list
```
You should see `llava:13b` in the list.

### 3.6 (Optional) Check Ollama Logs
```bash
tail -f ~/.ollama/logs/server.log
```

### 4. Access the App

| Service | URL |
|---|---|
| Application | http://localhost:5173 |
| phpMyAdmin | http://localhost:8080 |

## PHP my admin credentials
- Username: `root`
- Password: `secret123`

## Stopping the App
```bash
docker compose down
```