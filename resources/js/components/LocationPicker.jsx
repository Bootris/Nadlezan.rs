import { useState } from 'react';
import { MapContainer, TileLayer, Marker, useMapEvents, useMap } from 'react-leaflet';
import L from 'leaflet';

const NIS_CENTER = [43.3209, 21.8958];

const pinIcon = L.divIcon({
    className: 'pin-emoji',
    html: '📍',
    iconSize: [28, 28],
    iconAnchor: [14, 26],
});

function ClickHandler({ onPick }) {
    useMapEvents({
        click(e) {
            onPick([e.latlng.lat, e.latlng.lng]);
        },
    });
    return null;
}

function FlyTo({ position }) {
    const map = useMap();
    if (position) {
        map.flyTo(position, Math.max(map.getZoom(), 15), { duration: 0.6 });
    }
    return null;
}

export default function LocationPicker({ position, onChange, disabled }) {
    const [locating, setLocating] = useState(false);
    const [geoError, setGeoError] = useState(null);

    const useMyLocation = () => {
        if (!navigator.geolocation) {
            setGeoError('Tvoj pregledač ne podržava lociranje.');
            return;
        }
        setLocating(true);
        setGeoError(null);
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                onChange([pos.coords.latitude, pos.coords.longitude]);
                setLocating(false);
            },
            () => {
                setGeoError('Nismo dobili lokaciju — čekni na mapi ručno.');
                setLocating(false);
            },
            { enableHighAccuracy: true, timeout: 8000 },
        );
    };

    return (
        <div className={disabled ? 'pointer-events-none opacity-50' : ''}>
            <div className="h-52 overflow-hidden rounded-xl border border-kulisa-2">
                <MapContainer center={NIS_CENTER} zoom={13} scrollWheelZoom={false} className="h-full w-full">
                    <TileLayer
                        attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                        url="https://tile.openstreetmap.org/{z}/{x}/{y}.png"
                    />
                    <ClickHandler onPick={onChange} />
                    <FlyTo position={position} />
                    {position && <Marker position={position} icon={pinIcon} />}
                </MapContainer>
            </div>
            <div className="mt-2 flex items-center justify-between gap-2 text-xs">
                <button
                    type="button"
                    onClick={useMyLocation}
                    className="rounded-lg border border-kulisa-2 bg-kulisa px-3 py-1.5 text-svetlo hover:border-marquee hover:text-marquee transition-colors focus-visible:outline-2 focus-visible:outline-marquee"
                >
                    {locating ? 'Tražim te…' : '📡 Koristi moju lokaciju'}
                </button>
                <span className="text-sivo">
                    {position
                        ? `📍 ${position[0].toFixed(5)}, ${position[1].toFixed(5)}`
                        : 'Čekni na mapi gde je problem (nije obavezno)'}
                </span>
            </div>
            {geoError && <p className="mt-1 text-xs text-cinnabar">{geoError}</p>}
        </div>
    );
}
