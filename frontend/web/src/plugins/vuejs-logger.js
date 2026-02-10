import Vue from 'vue'
import VueLogger from 'vuejs-logger'
Vue.use(VueLogger, {
  logLevel: 'debug',
  separator: '|',
  isEnabled: true,
  stringifyArguments: false,
  showLogLevel: true,
  showMethodName: true,
  showConsoleColors: true,
})
//Vue.$log.debug('Plugin:', 'VueLogger init ...')

//logLevels :  ['debug', 'info', 'warn', 'error', 'fatal']
/* created() {
    this.$log.debug('test', this.a, 123)
    this.$log.info('test', this.b)
    this.$log.warn('test')
    this.$log.error('test')
    this.$log.fatal('test')
    externalFunction()
} */