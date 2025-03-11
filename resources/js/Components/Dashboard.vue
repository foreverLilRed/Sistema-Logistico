<script setup>
import Card from './Card.vue';
import CardContent from './CardContent.vue';
import CardDescription from './CardDescription.vue';
import CardHeader from './CardHeader.vue';
import CardTitle from './CardTitle.vue';
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row">
      <Card class="flex-1 p-6">
        <CardHeader class="flex mb-2 items-center justify-between">
          <div class="space-y-1">
            <CardTitle>Bienvenido, Pedro</CardTitle>
            <CardDescription>Resumen de tu actividad reciente</CardDescription>
          </div>
        </CardHeader>
        <CardContent>
          Contenido
        </CardContent>
      </Card>
    </div>

  </div>
</template>