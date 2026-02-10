<template>
    <div class="v-slider">
        <div class="v_slider__list" ref="list">
            <div class="v_slider__track" ref="track" :style="{width: width.track + 'px', transform: 'translate(-' + transform + 'px)', transition: 'transform ' + settings.timing + ' ' + settings.speed + 'ms'}">
                <slot></slot>
            </div>
        </div>
        <ul v-if="dots" class="v_slider__dots">
            
            <li v-for="n in numDot" @click="setDot(n)" :key="n"  :class="{'active': n == numDotActive}">
                <span></span>
            </li>
        </ul>

        <button v-if="nav" class="v_slider__prev" v-html="prevNav" @click="prevSlide"></button>
        <button v-if="nav" class="v_slider__next" v-html="nextNav" @click="nextSlide"></button>
    </div>
</template>
<script scoped src="./v-slider.js"></script>
<style lang="scss" src="./v-slider.scss"></style>