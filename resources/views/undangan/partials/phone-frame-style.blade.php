{{-- Gaya frame ponsel (iPhone / Android) untuk pratinjau undangan; dipakai di studio & halaman publik --}}
<style>
    .inv-device-toggle { display: inline-flex; padding: 4px; border-radius: 999px; background: #f1ebe6; }
    .inv-device-toggle button { padding: 6px 18px; border-radius: 999px; font-size: 12px; font-weight: 600; color: #6b5a5c; }
    .inv-device-toggle button.is-active { background: #470519; color: #fff; }
    .inv-device { --s: .7; --w: 393px; --h: 852px; --bezel: 11px; --radius: 50px; --status: 46px; position: relative; padding: var(--bezel); border-radius: var(--radius); background: linear-gradient(145deg, #2c2c30, #0d0d0f); box-shadow: 0 0 0 2px #4a4a50, 0 30px 60px -25px rgba(0,0,0,.55); }
    .inv-device.is-android { --w: 412px; --h: 915px; --s: .655; --bezel: 9px; --radius: 30px; --status: 36px; background: linear-gradient(145deg, #3a3d42, #16171a); box-shadow: 0 0 0 2px #5a5d63, 0 30px 60px -25px rgba(0,0,0,.55); }
    @media (max-width: 420px) {
      .inv-device { --s: .56; --bezel: 9px; }
      .inv-device.is-android { --s: .53; --bezel: 8px; }
    }
    .inv-device-screen { position: relative; width: calc(var(--w) * var(--s)); border-radius: calc(var(--radius) - var(--bezel)); overflow: hidden; background: #000; }
    .inv-device-status { height: calc(var(--status) * var(--s)); display: flex; align-items: center; justify-content: space-between; padding: 0 22px; color: #fff; font-size: 11px; font-weight: 600; position: relative; }
    .inv-device-icons { display: inline-flex; gap: 4px; align-items: center; }
    .inv-device-cam { position: absolute; left: 50%; transform: translateX(-50%); }
    .is-iphone .inv-device-cam { top: 6px; width: 78px; height: 22px; border-radius: 999px; background: #000; box-shadow: 0 0 0 1px #1d1d1f; }
    .is-android .inv-device-cam { top: 6px; width: 11px; height: 11px; border-radius: 50%; background: #0b0b0c; box-shadow: 0 0 0 2px #222; }
    .is-android .inv-device-status { justify-content: space-between; padding: 0 16px; }
    .inv-device-viewport { width: calc(var(--w) * var(--s)); height: calc((var(--h) - var(--status) - 30px) * var(--s)); overflow: hidden; background: #fff; }
    .inv-device-viewport iframe { width: var(--w); height: calc(var(--h) - var(--status) - 30px); border: 0; transform: scale(var(--s)); transform-origin: 0 0; display: block; }
    .inv-device-home { height: calc(30px * var(--s)); display: flex; align-items: center; justify-content: center; background: #000; }
    .inv-device-home span { width: 36%; height: 4px; border-radius: 999px; background: #e6e6e6; }
    .is-android .inv-device-home span { width: 26%; height: 3px; }
    .inv-device-btn { position: absolute; width: 3px; border-radius: 2px; background: #3b3b40; }
    .inv-device-btn-a { right: -3px; top: 150px; height: 64px; }
    .inv-device-btn-b { left: -3px; top: 120px; height: 40px; }
    .is-android .inv-device-btn-b { left: auto; right: -3px; top: 240px; height: 34px; }
    .inv-device-meta { display: flex; flex-wrap: wrap; gap: 6px 14px; justify-content: center; font-size: 11px; color: #6b5a5c; }
    .inv-device-meta button, .inv-device-meta a { font-weight: 600; color: #470519; text-decoration: underline; }
    .inv-device-note { font-size: 11px; color: #8a7a7c; text-align: center; max-width: 280px; }
</style>
