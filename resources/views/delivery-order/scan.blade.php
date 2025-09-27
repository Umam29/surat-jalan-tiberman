@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Scan Surat Jalan: {{ $unique_no ?? '—' }}</div>
                    <div class="card-body">
                        <div x-data="qrScanner()">
                            <video id="video" playsinline style="width:100%;height:300px;background:#000"></video>
                            <div class="mt-2">
                                <button class="btn btn-primary" @click.prevent="start()">Start Camera</button>
                                <button class="btn btn-danger" @click.prevent="stop()">Stop</button>
                            </div>
                            <div class="mt-2" x-text="message"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        function qrScanner() {
            return {
                scanner: null,
                message: '',
                async start() {
                    const video = document.getElementById('video');
                    this.scanner = new Html5Qrcode(video, result => this.onScan(result));
                    await this.scanner.start();
                    this.message = 'Camera running...';
                },
                stop() {
                    if (this.scanner) this.scanner.stop();
                    this.message = 'Stopped';
                },
                async onScan(result) {
                    console.log(result)
                    this.message = 'Scanned: ' + result;
                    let number = '{{ $number ?? '' }}';
                    try {
                        let url = new URL(result);
                        if (url.searchParams.get('number')) number = url.searchParams.get('number');
                        else {
                            const parts = url.pathname.split('/');
                            number = parts.pop() || number;
                        }
                    } catch (e) {}

                    let coords = {
                        lat: null,
                        lng: null
                    };
                    try {
                        await new Promise((res, rej) => {
                            navigator.geolocation.getCurrentPosition(p => {
                                coords.lat = p.coords.latitude;
                                coords.lng = p.coords.longitude;
                                res();
                            }, err => res(), {
                                enableHighAccuracy: true,
                                timeout: 5000
                            });
                        });
                    } catch (e) {}

                    this.stop();
                }
            }
        }
    </script>
