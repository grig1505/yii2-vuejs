
export const state = ()=>({
  country:[],
  sphere:[],
  type:[],
})
export const mutations = {
  setCountries(state, data) {
    state.country = data
  },
  setSphere(state, data) {
    state.sphere = data
  },
  setTypes(state, data) {
    state.type = data
  },
}
export const actions = {
  getCountries({ state, commit }) {
    return this.$axios.$get('/countries',).then(response => {
      //Эти преобразования для того что бы в dropDown работал filter
      var dropDownData = []
      for (var key in response){
        if(response[key]){
          dropDownData.push({data:response[key],id:key})
        }
      }
      commit('setCountries', dropDownData)
      return response
    })
  },
  getSphere({ state, commit }) {
    return this.$axios.$get('/sphere',).then(response => {
      var dropDownData = []
      for (var key in response){
        if(response[key]){
          dropDownData.push({data:response[key],id:key})
        }
      }
      commit('setSphere', dropDownData)
      return response
    })
  },
  getTypes({ state, commit }) {
    return this.$axios.$get('/types',).then(response => {
      var dropDownData = []
      for (var key in response){
        if(response[key]){
          dropDownData.push({data:response[key],id:key})
        }
      }
      commit('setTypes', dropDownData)
      return response
    })
  },
}
