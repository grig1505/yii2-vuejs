<template>
  <span v-if="false"></span>
</template>

<script>
export default {
  name: '',
  data() {
    return {
      title: '',
    }
  },
  created() {
    this.setMeta()
  },
  head() {
    return {
      title: this.title,
      meta: [
        { hid: 'description', content: this.$store.state.meta.description, name: 'description' },
      ],
    }
  },
  watch: {
    $route() {
      setTimeout(this.setMeta)
    },
  },
  methods: {
    setMeta() {
      this.title = this.$store.state.meta.title
      this.description = this.$store.state.meta.description
    },

  },
}
</script>

<style lang="scss">

</style>
