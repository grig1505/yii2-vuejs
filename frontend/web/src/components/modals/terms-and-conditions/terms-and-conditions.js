export default {
  name: "terms-and-conditions",
  // props:['content'],
  data(){
    return{
      scrollCount:0,
      scrollPath:0,
      touchStartPosition:0,
      scrollStartPosition:0,
    }

  },
  methods:{
    closeModal(){
      this.$emit('closeModal')
    },
    fastScroll(event){
      event.preventDefault()
      if(event.target === this.$refs.scrollBar){

        var limit = this.$refs.text.offsetHeight - this.$refs.content.scrollHeight,
          position = event.offsetY,
          cof =  Math.floor(limit /this.$refs.scrollBar.clientHeight)
        this.scrollPath = position-40
        this.scrollCount = position * cof
        if(position<=40){
          this.scrollCount = 0
          this.scrollPath = 0
        }
        if(position>=this.$refs.scrollBar.clientHeight - 80){
          this.scrollCount = limit
          this.scrollPath = this.$refs.scrollBar.clientHeight-80
        }
        this.scrollStart(event.clientY)
        //Двигаем контейнер
        this.$refs.content.style.top = this.scrollCount + 'px'
        //Двигаем курсор скрола
        this.$refs.scrollСursor.style.top = this.scrollPath + 'px'
      }

    },
    touchSroll(event) {
      //  Ограничение скрола
      var limit = this.$refs.text.offsetHeight - this.$refs.content.scrollHeight
      //Определяем расстояние
      var  path = (this.touchStartPosition - event.changedTouches[0].clientY)
      if (limit < (this.scrollCount - path)) {
        //  Сдвиг контейнера
        this.scrollCount = this.scrollCount - path
        //  Сдвиг курсора скрола
        this.scrollPath -= (this.$refs.scrollBar.clientHeight - 80) / Math.floor(limit / path)
        if (this.scrollCount > 0) {
          this.scrollCount = 0
          this.scrollPath = 0
        }
        //Двигаем контейнер
        this.$refs.content.style.top = this.scrollCount + 'px'
        //Двигаем курсор скрола
        this.$refs.scrollСursor.style.top = this.scrollPath + 'px'
      }
      //Запоминаем позицию касания
      this.touchStartPosition = Math.floor(event.changedTouches[0].clientY)
    },
    touchHandler(event) {
      //Устанавливаем начальную позицию события touch
      if (event.changedTouches) {
        this.touchStartPosition = Math.floor(event.changedTouches[0].clientY)
      }

    },
    scrollMove(event){
      var limit = this.$refs.text.offsetHeight - this.$refs.content.scrollHeight,
        path = (this.scrollStartPosition - event.clientY),
        cof =  Math.floor(limit /this.$refs.scrollBar.clientHeight)
      this.scrollPath -= path
      this.scrollCount -= path * cof
      if( this.scrollPath - path <= 0 ){
        this.scrollPath=0
        this.scrollCount = 0
      }
      if(this.scrollPath - path >= this.$refs.scrollBar.clientHeight - 80){
        this.scrollCount = limit
        this.scrollPath = this.$refs.scrollBar.clientHeight-80
      }


      this.$refs.content.style.top = this.scrollCount + 'px'
      this.$refs.scrollСursor.style.top = this.scrollPath + 'px'
      this.scrollStartPosition = event.clientY


    },
    scrollStart(scrollStartPosition){
      // event.preventDefault()
      this.scrollStartPosition = scrollStartPosition
      if(process.browser){
        document.addEventListener('mousemove',this.scrollMove)
        document.addEventListener('mouseup',this.stopScroll)

      }
    },
    stopScroll(){
      if(process.browser){
        document.removeEventListener('mousemove',this.scrollMove)
        document.removeEventListener('mouseup',this.stopScroll)
      }
    },
    scrollMouse(event){
      var limit = this.$refs.text.offsetHeight - this.$refs.content.scrollHeight,
        deltaY=event.deltaY
      this.scrollCount -= deltaY
      this.scrollPath -= (this.$refs.scrollBar.clientHeight - 80) / Math.floor(limit / deltaY)
      if(this.scrollCount<=limit ){
        this.scrollCount = limit
        this.scrollPath = this.$refs.scrollBar.clientHeight - 80
      }
      if(this.scrollCount>=0){
        this.scrollCount = 0
        this.scrollPath = 0
      }
      this.$refs.scrollСursor.style.top = this.scrollPath + 'px'
      this.$refs.content.style.top = this.scrollCount + 'px'
    },
  },

  computed:{
    agreement(){
      return this.$store.state.content.userAgreement
    },
  },

  created(){
    this.$store.dispatch('content/getUserAgreement')
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('content/getUserAgreement')
    },
  },

}
