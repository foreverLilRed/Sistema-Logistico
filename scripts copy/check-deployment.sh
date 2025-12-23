#!/bin/bash
# Script de diagnóstico para verificar el despliegue

echo "=== Verificando despliegue de Logistica ==="
echo ""

echo "1. Verificando contenedores Docker..."
docker ps -a | grep logistica || echo "❌ No se encontraron contenedores de Logistica"
echo ""

echo "2. Verificando si el puerto 8080 está en uso..."
netstat -tuln | grep 8080 || ss -tuln | grep 8080 || echo "❌ El puerto 8080 no está en uso"
echo ""

echo "3. Verificando logs del contenedor..."
if docker ps | grep -q logistica-app; then
    echo "Logs recientes del contenedor:"
    docker logs --tail 50 logistica-app
else
    echo "❌ El contenedor logistica-app no está corriendo"
fi
echo ""

echo "4. Verificando conectividad al puerto 8080..."
curl -I http://127.0.0.1:8080 2>&1 | head -5 || echo "❌ No se puede conectar a http://127.0.0.1:8080"
echo ""

echo "5. Verificando configuración de nginx del VPS..."
echo "Configuración actual:"
grep -A 5 "proxy_pass" /etc/nginx/sites-enabled/default || echo "No se encontró proxy_pass"
echo ""

echo "=== Diagnóstico completado ==="

