<?php

session_start();

// simply check if the user is logged in, if not redirect to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: ./login.html');
    exit;
}

?><!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <title>IDK</title>

        <link rel="stylesheet" href="./css/base.css" />
        <link rel="stylesheet" href="./css/app.css" />
    </head>

    <body>
        <main id="app" class="app">
            <!-- Application Header -->
            <header id="app-header" class="app-header">
                <h1 class="app-title">MarkBase</h1>

                <p class="app-description">
                    A simple Markdown renderer built with PHP.
                </p>
            </header>

            <!-- Markdown Input Section -->
            <section id="editor-section" class="editor-section">
                <h2 class="section-title">Markdown Editor</h2>

                <form
                    id="markdown-form"
                    class="markdown-form"
                    enctype="multipart/form-data"
                >
                    <!-- Document Title -->
                    <div id="title-input-container" class="input-container">
                        <label for="document-title"> Document Title </label>

                        <input
                            type="text"
                            id="document-title"
                            name="title"
                            class="document-title-input"
                            placeholder="Untitled document"
                        />
                    </div>

                    <!-- Markdown Text Input -->
                    <div id="text-input-container" class="input-container">
                        <label for="markdown-input"> Write Markdown </label>

                        <textarea
                            id="markdown-input"
                            name="markdown"
                            class="markdown-input"
                            placeholder="Write your Markdown here..."
                            rows="15"
                        ></textarea>
                    </div>

                    <!-- File Upload -->
                    <div id="file-input-container" class="input-container">
                        <label for="markdown-file">
                            Or upload a Markdown file
                        </label>

                        <input
                            type="file"
                            id="markdown-file"
                            name="file"
                            class="markdown-file-input"
                            accept=".md,text/markdown,text/plain"
                        />
                    </div>

                    <!-- Editor Actions -->
                    <div id="editor-actions" class="editor-actions">
                        <button
                            type="submit"
                            id="render-button"
                            class="render-button"
                        >
                            Render Markdown
                        </button>

                        <button
                            type="button"
                            id="save-button"
                            class="save-button"
                        >
                            Save Document
                        </button>

                        <button
                            type="reset"
                            id="clear-button"
                            class="clear-button"
                        >
                            Clear
                        </button>
                    </div>
                </form>

                <p
                    id="editor-status"
                    class="editor-status"
                    role="status"
                    aria-live="polite"
                ></p>
            </section>

            <!-- Markdown Preview Section -->
            <section id="preview-section" class="preview-section">
                <header class="preview-header">
                    <h2 class="section-title">Preview</h2>
                </header>

                <div id="preview-container" class="preview-container">
                    <iframe
                        id="preview-frame"
                        class="preview-frame"
                        title="Rendered Markdown preview"
                        sandbox=""
                    ></iframe>
                </div>
            </section>

            <!-- Saved Documents Section -->
            <section id="documents-section" class="documents-section">
                <header class="documents-header">
                    <h2 class="section-title">Saved Documents</h2>

                    <button
                        type="button"
                        id="new-document-button"
                        class="new-document-button"
                    >
                        New Document
                    </button>
                </header>

                <ul id="documents-list" class="documents-list"></ul>

                <p
                    id="documents-status"
                    class="documents-status"
                    role="status"
                    aria-live="polite"
                ></p>
            </section>
        </main>

        <!-- API Integration -->
        <script>

            // get the needed items
            const form = document.getElementById("markdown-form");

            const titleInput = document.getElementById("document-title");
            const markdownInput = document.getElementById("markdown-input");
            const fileInput = document.getElementById("markdown-file");

            const renderButton = document.getElementById("render-button");
            const saveButton = document.getElementById("save-button");
            const clearButton = document.getElementById("clear-button");

            const statusMessage = document.getElementById("editor-status");
            const previewFrame = document.getElementById("preview-frame");

            const documentsList = document.getElementById("documents-list");
            const documentsStatus = document.getElementById("documents-status");
            const newDocumentButton = document.getElementById("new-document-button");

            // the currently loaded document ID (null when editing a new doc)
            let currentDocumentId = null;

            // load the list of saved documents from the API
            async function loadDocuments() {
                documentsStatus.textContent = "Loading documents...";

                try {
                    const response = await fetch("./api/documents/list.php", {
                        method: "GET",
                    });

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.error || "Failed to load documents.",
                        );
                    }

                    renderDocuments(result.documents);

                    documentsStatus.textContent =
                        result.documents.length === 0
                            ? "No saved documents yet."
                            : "";
                } catch (error) {
                    documentsStatus.textContent = error.message;

                    console.error("MarkBase document listing error:", error);
                }
            }

            // render the saved documents as a list
            function renderDocuments(documents) {
                documentsList.innerHTML = "";

                documents.forEach((doc) => {
                    const item = document.createElement("li");
                    item.className = "document-item";
                    item.dataset.id = doc.id;

                    const title = document.createElement("span");
                    title.className = "document-title";
                    title.textContent = doc.title;

                    const meta = document.createElement("span");
                    meta.className = "document-meta";
                    meta.textContent =
                        (doc.original_filename || "no file") +
                        " — " +
                        doc.created_at;

                    const openButton = document.createElement("button");
                    openButton.type = "button";
                    openButton.className = "document-open-button";
                    openButton.textContent = "Open";
                    openButton.addEventListener("click", () => openDocument(doc.id));

                    const deleteButton = document.createElement("button");
                    deleteButton.type = "button";
                    deleteButton.className = "document-delete-button";
                    deleteButton.textContent = "Delete";
                    deleteButton.addEventListener("click", () => deleteDocument(doc.id));

                    item.append(title, meta, openButton, deleteButton);
                    documentsList.append(item);
                });
            }

            // load a saved document into the editor
            async function openDocument(id) {
                statusMessage.textContent = "Loading document...";

                try {
                    const response = await fetch(
                        "./api/documents/get.php?id=" + encodeURIComponent(id),
                        { method: "GET" },
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.error || "Failed to load document.",
                        );
                    }

                    const doc = result.document;

                    currentDocumentId = doc.id;
                    titleInput.value = doc.title;
                    markdownInput.value = doc.markdown_content;

                    saveButton.textContent = "Update Document";
                    statusMessage.textContent = "Document loaded.";

                    renderMarkdown();
                } catch (error) {
                    statusMessage.textContent = error.message;

                    console.error("MarkBase document open error:", error);
                }
            }

            // delete a saved document
            async function deleteDocument(id) {
                documentsStatus.textContent = "Deleting document...";

                try {
                    const response = await fetch("./api/documents/delete.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({ id: id }),
                    });

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.error || "Failed to delete document.",
                        );
                    }

                    // reset the editor if the open document was deleted
                    if (currentDocumentId === id) {
                        resetEditor();
                    }

                    await loadDocuments();
                } catch (error) {
                    documentsStatus.textContent = error.message;

                    console.error("MarkBase document delete error:", error);
                }
            }

            // save the current document (create or update)
            async function saveDocument() {
                const title = titleInput.value.trim();
                const markdown = markdownInput.value;

                if (title === "") {
                    statusMessage.textContent = "Please enter a document title.";
                    return;
                }

                saveButton.disabled = true;
                statusMessage.textContent = "Saving document...";

                try {
                    const isUpdate = currentDocumentId !== null;

                    const url = isUpdate
                        ? "./api/documents/update.php"
                        : "./api/documents/save.php";

                    const payload = isUpdate
                        ? {
                              id: currentDocumentId,
                              title: title,
                              markdown_content: markdown,
                          }
                        : {
                              title: title,
                              markdown_content: markdown,
                          };

                    const response = await fetch(url, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify(payload),
                    });

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.error || "Failed to save document.",
                        );
                    }

                    if (!isUpdate) {
                        currentDocumentId = result.document.id;
                        saveButton.textContent = "Update Document";
                    }

                    statusMessage.textContent = "Document saved successfully.";

                    await loadDocuments();
                } catch (error) {
                    statusMessage.textContent = error.message;

                    console.error("MarkBase document save error:", error);
                } finally {
                    saveButton.disabled = false;
                }
            }

            // reset the editor to a brand new document
            function resetEditor() {
                currentDocumentId = null;
                form.reset();
                previewFrame.srcdoc = "";
                saveButton.textContent = "Save Document";
                statusMessage.textContent = "";
            }

            // render Markdown into the preview
            async function renderMarkdown() {
                const selectedFile = fileInput.files[0];
                const markdown = markdownInput.value;

                if (!selectedFile && markdown.trim() === "") {
                    statusMessage.textContent =
                        "Please enter Markdown or select a file.";
                    return;
                }

                renderButton.disabled = true;
                statusMessage.textContent = "Rendering Markdown...";

                try {
                    let response;

                    // File upload takes precedence over text input.
                    if (selectedFile) {
                        const formData = new FormData();

                        formData.append("file", selectedFile);

                        response = await fetch("./api/render.php", {
                            method: "POST",
                            body: formData,
                        });
                    }

                    // Send raw Markdown as JSON.
                    else {
                        response = await fetch("./api/render.php", {
                            method: "POST",

                            headers: {
                                "Content-Type": "application/json",
                            },

                            body: JSON.stringify({
                                markdown: markdown,
                            }),
                        });
                    }

                    // Parse API response
                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.error || "Markdown rendering failed.",
                        );
                    }

                    // Display rendered HTML inside a sandboxed iframe.
                    previewFrame.srcdoc = `
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    </head>
                    <body>
                        ${result.html}
                    </body>
                    </html>
                `;

                    statusMessage.textContent =
                        "Markdown rendered successfully.";
                } catch (error) {
                    statusMessage.textContent = error.message;

                    console.error("MarkBase rendering error:", error);
                } finally {
                    renderButton.disabled = false;
                }
            }

            // handle Markdown submission (render only)
            form.addEventListener("submit", (event) => {
                event.preventDefault();

                renderMarkdown();
            });

            // save the current document
            saveButton.addEventListener("click", saveDocument);

            // start a new, empty document
            newDocumentButton.addEventListener("click", resetEditor);

            // Clear editor and preview
            clearButton.addEventListener("click", () => {
                resetEditor();
            });

            // initial load of saved documents
            loadDocuments();
        </script>
    </body>
</html>