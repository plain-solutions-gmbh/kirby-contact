<template>
  <k-field class="k-contact-field" v-bind="$props">
    <k-draggable
      :list="items"
      handle=".contact-toggle"
      :options="{
        disabled: sortable === false,
        //Cause conflict with the dropdown
        delay: 500,
      }"
      @sort="save"
    >
      <contact-item
        v-for="(item, index) in items"
        v-bind="$props"
        :key="index"
        :row="item"
        :fields="drawerFields"
        :index="index"
        :more="more"
        :filteredoptions="filteredChoice"
        :options="choice"
        @remove="remove"
        @update="update"
        @add="add"
        @open="open"
      />
    </k-draggable>
    <k-empty
      v-if="items.length === 0"
      :data-invalid="isInvalid"
      :text="empty"
      icon="list-bullet"
      @click="add()"
    />

    <footer v-if="more" class="contact-footer">
      <k-button
        :title="$t('add')"
        icon="add"
        size="xs"
        variant="filled"
        @click="add()"
      />
    </footer>
  </k-field>
</template>

<script>
export default {
  props: {
    options: Array,
    value: {
      type: Array,
      default: () => [],
    },
    label: String,
    max: Number,
    sortable: Boolean,
    empty: String,
    prepend: Boolean,
    disabled: Boolean,
    fields: Object,
  },
  emits: ["input"],
  data() {
    return {
      items: [...this.value],
    };
  },
  watch: {
    value(value) {
      this.items = [...value];
    },
  },
  computed: {
    choice() {
      return this.options.map((option) => {
        return {
          html: true,
          image: { icon: option.icon, color: option.color },
          disabled: this.disabled || option.disabled,
          text: option.label,
          value: option.type,
          url: option?.output?.contact ?? null,
        };
      });
    },
    drawerFields() {
      return Object.keys(this.fields)
      .filter(key => !['type', 'value'].includes(key))
      .reduce((obj, key) => {
        obj[key] = this.fields[key];
        return obj;
      }, {});
    },
    filteredChoice() {
      const filter = this.items.map((item) => item.type);
      return this.choice.filter((option) => !filter.includes(option.value));
    },
    more() {
      if (this.max && this.items.length > this.max) {
        return false;
      }
      return this.filteredChoice.length > 0;
    },
  },
  methods: {
    save() {
      this.$emit("input", [...this.items]);
    },
    update(i, value) {
      this.items.splice(i, 1, value);
      this.save();
    },
    remove(i) {
      this.items.splice(i, 1);
      this.save();
    },
    add(index) {
      if (this.filteredChoice.length === 0) {
        return;
      }

      index ??= this.prepend ? 0 : this.items.length;
      this.items.splice(index, 0, {
        type: this.filteredChoice[0].value,
      });
      this.save();
    },
    navigate(index, step) {
      if (this.disabled === true || !this.items[index + step]) {
        return;
      }

      this.open(index + step, true);
    },
    open(index, replace = false) {
      const item = this.items[index];

      if (this.disabled === true || item === undefined) {
        return false;
      }

      this.$panel.drawer.open({
        component: "k-structure-drawer",
        id: this.id,
        props: {
          icon: this.icon ?? "list-bullet",
          next: this.items[index + 1],
          prev: this.items[index - 1],
          tabs: {
            content: {
              fields: this.drawerFields,
            },
          },
          title: this.label,
          value: item,
        },
        replace: replace,
        on: {
          input: (value) => {
            this.update(index, { ...this.items[index], ...value });
          },
          next: () => {
            this.navigate(index, 1);
          },
          prev: () => {
            this.navigate(index, -1);
          },
          remove: () => {
            this.remove(index);
            this.$panel.drawer.close();
          },
        },
      });
    },
  },
};
</script>

<style>
.contact-item {
  padding-bottom: var(--spacing-1);
}
.contact-footer {
  display: flex;
  justify-content: center;
  padding-top: var(--spacing-2);
}
</style>
