<template>
  <div class="auth-shell">
    <div class="auth-ambient"></div>
    <div class="container position-relative">
      <div class="row min-vh-100 align-items-center justify-content-center py-5">
        <div class="col-lg-10">
          <div class="row g-4 align-items-center">
            <div class="col-lg-5">
              <div class="auth-copy text-white">
                <span class="pill-tag mb-3">Rentiva SaaS</span>
                <h1 class="display-5 fw-bold">Run your car rental agency from one premium workspace.</h1>
                <p class="lead text-white-50">
                  Manage vehicles, clients, reservations, contracts, payments, documents, and subscription approvals with a workflow built for growing agencies.
                </p>
              </div>
            </div>
            <div class="col-lg-7">
              <div class="glass-panel auth-card">
                <slot />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
