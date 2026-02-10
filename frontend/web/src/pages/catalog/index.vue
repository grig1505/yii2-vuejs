<template>
    <div class="catalog">
      <page-title :title="$t('TITLE_CATALOG')"/>

      <div class="wrapper-catalog" ref="wrapper">
        <div class="departament-container" ref="departamentContainer">
          <departament
            v-for="departament in sortArrays(departaments)"
            :departament="departament"
            :key="departament.id"
          />
 
        </div>
      </div>
    </div>
</template>

<script src="./catalog.js" scoped></script>
<style lang="scss" src="./catalog.scss" scoped></style>
