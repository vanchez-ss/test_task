<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  product: Object,
})
</script>

<template>
	<div class="container">
		<Link href="/" class="back-link">
			<span class="back-arrow">←</span>
			Назад к каталогу
		</Link>

		<div class="product-detail">
			<div class="product-header">
				<span class="category-badge">{{ product.category.name }}</span>
				<h1 class="product-title">{{ product.name }}</h1>
				<div class="product-meta">
					<div class="meta-item">
						<span class="meta-label">ID товара</span>
						<span class="meta-value">#{{ product.id }}</span>
					</div>
					<div class="meta-item">
						<span class="meta-label">Категория</span>
						<span class="meta-value">{{ product.category.name }}</span>
					</div>
				</div>
			</div>

			<div class="product-content">
				<div class="product-main">
					<div class="price-section">
						<span class="price-label">Цена</span>
						<div class="price-display">
							<span class="price-amount">{{ Number(product.price).toLocaleString('ru-RU') }}</span>
							<span class="price-currency">₽</span>
						</div>
					</div>

					<div class="description-section">
						<h2 class="section-title">Описание</h2>
						<p class="description-text">{{ product.full_description || product.description }}</p>
					</div>
				</div>

				<div class="product-sidebar">
					<div class="info-card">
						<h3 class="card-title">📦 Характеристики</h3>
						<div class="characteristics">
							<div class="char-item">
								<span class="char-label">Наименование</span>
								<span class="char-value">{{ product.name }}</span>
							</div>
							<div class="char-item">
								<span class="char-label">Артикул</span>
								<span class="char-value">ART-{{ product.id }}</span>
							</div>
							<div class="char-item">
								<span class="char-label">В наличии</span>
								<span class="char-value in-stock">✓ В наличии</span>
							</div>
							<div class="char-item">
								<span class="char-label">Категория</span>
								<span class="char-value">{{ product.category.name }}</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>