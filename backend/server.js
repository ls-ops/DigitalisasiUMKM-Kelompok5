const express = require("express");

const app = express();
const port = Number(process.env.PORT) || 3000;
const telemetryRecords = [];

app.use(express.json({ limit: "32kb" }));

app.get("/", (_req, res) => {
  res.json({
    name: "Digitalisasi UMKM API",
    status: "ok",
    endpoints: {
      telemetry: "/api/telemetry",
    },
  });
});

app.post("/api/telemetry", (req, res) => {
  const payload = req.body;

  if (payload === null || typeof payload !== "object" || Array.isArray(payload)) {
    return res.status(400).json({
      error: "Request body must be a JSON object.",
    });
  }

  const record = {
    ...payload,
    id: telemetryRecords.length + 1,
    receivedAt: new Date().toISOString(),
  };

  telemetryRecords.push(record);
  return res.status(201).json({ telemetry: record });
});

app.get("/api/telemetry", (_req, res) => {
  res.json({
    count: telemetryRecords.length,
    telemetry: telemetryRecords,
  });
});

app.use((err, _req, res, next) => {
  if (err instanceof SyntaxError && "body" in err) {
    return res.status(400).json({ error: "Request body contains invalid JSON." });
  }

  if (err) {
    console.error(err);
    return res.status(500).json({ error: "Internal server error." });
  }

  return next();
});

app.listen(port, "0.0.0.0", () => {
  console.log(`Digitalisasi UMKM API listening on port ${port}`);
});
