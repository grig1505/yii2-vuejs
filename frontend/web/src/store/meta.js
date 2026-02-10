export const store = () => ({
  title: '',
  description: '',
})

export const getters = {
}

export const actions = {
  setMeta({ commit }, meta) {
    //console.log(meta)
    if (meta.title) {
      commit('SET_TITLE', meta.title)
    }

    if (meta.description) {
      commit('SET_DESCRIPTION', meta.description)
    }
  },
}

export const mutations = {
  SET_TITLE(state, data) {
    state.title = data
  },
  SET_DESCRIPTION(state, data) {
    state.description = data
  },

}
