// RealTimeMap.js
import React, { useEffect, useState } from 'react';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js'; // The engine behind the scenes

const RealTimeMap = () => {
    const [prices, setPrices] = useState({});

    useEffect(() => {
        // 1. Connect to the WebSocket Server
        const echo = new Echo({
            broadcaster: 'pusher',
            key: 'your-api-key',
            cluster: 'mt1',
            forceTLS: true
        });

        // 2. Listen for the "PriceChanged" shout
        echo.channel('gas-prices')
            .listen('PriceChanged', (e) => {
                console.log('Live update received!', e);
                
                // 3. Update the state (this makes the UI change instantly)
                setPrices(prev => ({
                    ...prev,
                    [e.stationId]: e.newPrice
                }));
            });

        return () => echo.disconnect();
    }, []);

    return (
        <div className="dashboard">
            <h2>Live Price Feed</h2>
            <ul>
                {Object.entries(prices).map(([id, price]) => (
                    <li key={id} className="fade-in">
                        Station #{id}: <strong>${price}</strong>
                    </li>
                ))}
            </ul>
        </div>
    );
};