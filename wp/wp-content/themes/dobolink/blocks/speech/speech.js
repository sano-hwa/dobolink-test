(function (blocks, element, blockEditor, data, domReady) {
  var el = element.createElement;
  var useBlockProps = blockEditor.useBlockProps;
  var InnerBlocks = blockEditor.InnerBlocks;
  var assets = window.dobolinkSpeech || {};

  blocks.registerBlockType("dobolink/speech", {
    edit: function () {
      var props = useBlockProps({ className: "lab-speech" });
      return el(
        "div",
        props,
        el(
          "div",
          { className: "lab-speech__avatar", "aria-hidden": "true" },
          el("img", { src: assets.avatar || "", alt: "" })
        ),
        el("img", {
          className: "lab-speech__tail",
          src: assets.tail || "",
          alt: "",
          width: 48,
          height: 33,
        }),
        el(
          "div",
          { className: "lab-speech__bubble" },
          el(InnerBlocks, {
            allowedBlocks: ["core/paragraph"],
            template: [
              [
                "core/paragraph",
                { placeholder: "セリフを入力してください。" },
              ],
            ],
            templateLock: false,
          })
        )
      );
    },
    save: function () {
      return el(InnerBlocks.Content);
    },
  });

  domReady(function () {
    if (!data.select("core/editor")) {
      blocks.unregisterBlockType("dobolink/speech");
      return;
    }
    var unsubscribe = data.subscribe(function () {
      var editor = data.select("core/editor");
      if (!editor || typeof editor.getCurrentPostType !== "function") {
        return;
      }
      var postType = editor.getCurrentPostType();
      if (!postType) {
        return;
      }
      unsubscribe();
      if (postType !== "articles") {
        blocks.unregisterBlockType("dobolink/speech");
      }
    });
  });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.data, window.wp.domReady);
