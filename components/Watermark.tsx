import React from 'react';

export const Watermark: React.FC = () => {
    return (
        <div className="absolute inset-0 pointer-events-none flex items-center justify-center overflow-hidden z-[50]">
            <div
                className="text-red-600/20 font-black text-6xl uppercase tracking-tighter whitespace-nowrap rotate-[-35deg] border-8 border-red-600/20 px-8 py-4 rounded-3xl"
                style={{ fontSize: '4rem' }}
            >
                Wrong Authorization PIN
            </div>
        </div>
    );
};
