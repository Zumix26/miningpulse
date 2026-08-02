# MiningPulse

Monitoring for BTC ASIC mining racks — overheat and smoke detection with
camera confirmation, so you don't send security or the fire department
chasing a false alarm, and you actually have a chance of catching a fire
(or a break-in) before it's too late.

## Why this exists

Two things keep coming up when you talk to people running mining farms:
overheating ASICs are a real fire risk, and containers full of hardware
in a field somewhere are an obvious theft target. Cheap smoke/heat
sensors exist, but on their own they're noisy — a stuck fan or a dusty
sensor triggers the same alarm as an actual fire, and after the third
false call nobody trusts the system anymore.

The fix I landed on: pair a cheap point sensor per rack with a camera
node per container. The sensor does the fast detection (temperature,
smoke), the camera gives you a frame to look at before you decide it's
real. Same idea covers unauthorized access — a door/motion trigger plus
a picture is a lot more actionable than a text that just says "alert".

## How it's put together

- **RackSensorNode** — battery-powered point sensor bolted to a rack,
  reports temperature/smoke over LoRa. Runs an RTC power-gating cycle
  because most of these sites don't have reliable mains power at the
  node level.
- **VisionNode** — camera in the container, sends chunked JPEG over LoRa
  (no Wi-Fi out there) whenever it's asked to confirm something.
- **Gateway** — the thing that actually talks to the cloud; sensors and
  cameras talk to it locally. Each gateway gets its own HMAC secret at
  registration time, shown once — don't lose it.
- **IncidentEvent** — what gets created when a sensor fires. Has a type
  (`overheat` / `smoke` / `intrusion`) and a confirmation status that
  moves `pending → confirmed / false_positive → resolved` once a camera
  frame (or a person) weighs in.

Backend is Laravel 12, DDD-ish (Domain / Application / Infrastructure),
Doctrine ORM on Postgres, RabbitMQ for the sensor/camera event stream,
ClickHouse for the time-series side of things, Redis for caching.
Frontend is Vue 3 + TypeScript. `insect-ai/` is a small FastAPI service
that scores camera frames — right now it's a stub that returns a random
detection, the real CV model is a separate project.

Full write-up of the entities, event flow and RabbitMQ/ClickHouse
topology is in [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Running it

```bash
docker compose -f docker-compose.local.yml up -d --build
docker exec backend_local php artisan migrate --force
```

- backend: `http://localhost:8000`
- frontend: `http://localhost:8081`
- RabbitMQ management: `http://localhost:15672`
- vision-ai: `http://localhost:5000`

First boot, give RabbitMQ ~45 seconds to import its queue definitions —
the AMQP consumer containers will look like they're crash-looping until
it's up, they recover on their own (`restart: always`).

Production is `docker compose up -d` with real values in `.env` (see
`.env.example`). Details in [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

## API

All endpoints under `/api/v1`, documented in [docs/API.md](docs/API.md).
One thing worth flagging up front: `POST /vision-captures` always
returns 501 — camera frames only ever arrive over AMQP from the
gateway, that HTTP route exists for contract completeness, not for
actual use.

## Where this stands right now

Being straight about what's solid and what isn't:

- Domain model, event flow, HMAC auth on gateways — implemented and
  tested against a running stack.
- `vision-ai` is a stub. Wiring an `IncidentEvent` to the
  `VisionCapture` that confirmed it isn't automated yet — you'd do that
  triage step by hand for now.
- `RackSensorNodeController` is missing a `destroy()` method even
  though the route is declared for it.
- The `notifications`/`monitoring` queues that a couple of listeners
  push to aren't wired up to a worker in docker-compose yet.

None of this is hidden in the code — see the "known limitations"
section at the bottom of [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md)
for the full list.
