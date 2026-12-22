panel.plugin("plandalf/checkout", {
  blocks: {
    "plandalf-buy": {
      template: '<div><strong>{{ content.label || "Buy now" }}</strong> · {{ content.slug || "Checkout slug" }}</div>'
    },
    "plandalf-inline": {
      template: '<div>Inline Checkout · {{ content.slug || "Checkout slug" }}</div>'
    },
    "plandalf-timer": {
      template: '<div>Deadline timer · {{ content.slug || "Deadline timer slug" }}</div>'
    }
  }
});
