curl -X POST http://localhost:8888/TPTII_Database/api/insert_sensor.php \
  -H "Content-Type: application/json" \
  -d '{
        "sensor_name": "jojon_temp",
        "value": 67.5,
        "timestamp": "2025-10-03 18:30:00"
      }'
