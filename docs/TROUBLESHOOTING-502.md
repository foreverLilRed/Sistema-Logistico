# Solución para Error 502 Bad Gateway

## Diagnóstico del Problema

El error 502 indica que nginx del VPS no puede conectarse al backend en `127.0.0.1:8080`.

### Pasos para Diagnosticar

1. **Verificar si el contenedor Docker está corriendo:**
   ```bash
   docker ps | grep logistica-app
   ```

2. **Verificar si el puerto 8080 está escuchando:**
   ```bash
   netstat -tuln | grep 8080
   # o
   ss -tuln | grep 8080
   ```

3. **Verificar logs del contenedor:**
   ```bash
   docker logs logistica-app
   ```

4. **Probar conectividad directa:**
   ```bash
   curl -I http://127.0.0.1:8080
   ```

5. **Verificar configuración de docker-compose:**
   ```bash
   cd /var/www/logistica.grupoavitare.com  # o donde esté tu proyecto
   docker compose ps
   ```

## Soluciones

### Solución 1: Reiniciar el contenedor Docker

```bash
cd /var/www/logistica.grupoavitare.com
docker compose down
docker compose up -d --build
```

### Solución 2: Verificar que el contenedor esté escuchando correctamente

```bash
# Verificar que el contenedor esté corriendo
docker ps

# Verificar logs
docker logs logistica-app

# Verificar que el puerto esté mapeado
docker port logistica-app
```

### Solución 3: Verificar configuración de nginx del VPS

Asegúrate de que el archivo `/etc/nginx/sites-enabled/default` tenga:

```nginx
location / {
    proxy_pass http://127.0.0.1:8080;
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;
    
    # Timeouts para evitar 502
    proxy_connect_timeout 60s;
    proxy_send_timeout 60s;
    proxy_read_timeout 60s;
}
```

Luego reinicia nginx:
```bash
sudo nginx -t
sudo systemctl reload nginx
```

### Solución 4: Verificar firewall

Asegúrate de que el puerto 8080 no esté bloqueado:

```bash
sudo ufw status
# Si está activo, permite el puerto localmente
sudo ufw allow from 127.0.0.1 to any port 8080
```

## Script de Diagnóstico Automático

Ejecuta el script de diagnóstico:

```bash
chmod +x scripts/check-deployment.sh
./scripts/check-deployment.sh
```

## Si el problema persiste

1. Verifica que el archivo `.env` esté correctamente configurado
2. Verifica que la base de datos esté accesible desde el contenedor
3. Revisa los logs completos: `docker logs -f logistica-app`
4. Verifica los logs de nginx del VPS: `sudo tail -f /var/log/nginx/error.log`

