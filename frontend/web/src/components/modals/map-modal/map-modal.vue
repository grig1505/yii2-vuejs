<template>
    <div class="map-modal">
      <yandex-map
        @map-was-initialized="hideLoader()"
      zoom="17"
        :controls="['zoomControl']"
      :coords="[data.latitude, data.longitude]">
      <ymap-marker
      marker-id="2"
      marker-type="placemark"
      :coords="[data.latitude, data.longitude]"
      :hint-content="data.name"
      :balloon="{header: data.name, body: data.address}"
      :icon="{color: 'red'}"
      cluster-name="1"
      ></ymap-marker>
      </yandex-map>
      <img v-if="loader" class="loader" src="../../../assets/images/loader.svg" alt="">
      <div class="close-button" @click="closeModal()">
        <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
    </div>
</template>

<script src="./map-modal.js"></script>

<style scoped lang="scss" src="./map-modal.scss"></style>
