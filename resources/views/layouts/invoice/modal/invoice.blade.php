<!-- Modal Overlay -->
<div id="modal-background" class="modal-background" hidden>
    
    <div id="closeModalBtn" class="modal-close">×</div>
    <div class="modal-popup">
        <iframe
            id="iframe-invoice"
            title="Invoice"
            src={{ $url }}
            frameborder="0"
            class="iframe-invoice"
        ></iframe>
    </div>
</div>
<style>
    .modal-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .modal-popup {
        background: #fff;
        padding: 0;
        border-radius: 8px;
        position: relative;
        z-index: 2;
        width: 90%;
        max-width: 800px;
        height: 80vh;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }

    .modal-close {
        position: absolute;
        top: 2%;
        right: 6%;
        z-index: 3; /* must be higher than .modal-popup */
        
        font-size: 30px;
        cursor: pointer;
        color: #333;

        height: 30px;
        width: 30px;
        background-color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        border: 1px solid #ccc;
        border-bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .iframe-invoice {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>
