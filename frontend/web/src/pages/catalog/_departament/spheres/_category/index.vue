<template>
  <div class="spheres-category">
    <div class="spheres-category__content">
      <h1>{{ $t('SPHERE_CATEGORY_TITLE') }}: {{ currentCategory.title }}</h1>
      <p class="all-spheres__subheader" v-if="$i18n.locale !== 'ru'">{{ $t('ALL_SPHERES_SUBTITLE') }}</p>
      <ul class="spheres-category__products-list" v-if="$i18n.locale === 'ru'">
        <li v-for="item in allProducts" :key="item.title">
          <nuxt-link
            :to="localePath({
                          name: 'productName',
                          params: { productName: $urlRusLat(item.title) + '-' + item.id }
                    })"
            v-text="item.title"
          />
        </li>
      </ul>
    </div>
  </div>
</template>

<script src="./index.js">
</script>

<style scoped lang="scss" src="./index.scss">
</style>
