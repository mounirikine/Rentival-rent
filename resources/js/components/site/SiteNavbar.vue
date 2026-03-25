<template>
  <nav class="navbar navbar-expand-lg site-navbar">
    <div class="container">
      <RouterLink class="navbar-brand fw-bold" to="/">Rentiva</RouterLink>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="siteNav" class="collapse navbar-collapse">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li v-for="link in publicLinks" :key="link.to" class="nav-item">
            <RouterLink class="nav-link" :to="link.to">{{ link.name }}</RouterLink>
          </li>
        </ul>
        <div class="d-flex gap-2">
          <RouterLink class="btn btn-link text-decoration-none" to="/login">Login</RouterLink>
          <RouterLink class="btn btn-primary px-4" to="/register">Get Started</RouterLink>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import { publicLinks } from '../../config/navigation';
</script>
