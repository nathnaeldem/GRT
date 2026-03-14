import React, { useState } from 'react';

interface PinModalProps {
    onVerify: (pin: string) => Promise<void>;
    onClose: () => void;
    isLoading: boolean;
    error: string | null;
}

export const PinModal: React.FC<PinModalProps> = ({ onVerify, onClose, isLoading, error }) => {
    const [pin, setPin] = useState('');

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (pin.length > 0) {
            onVerify(pin);
        }
    };

    return (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-[100] backdrop-blur-sm">
            <div className="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md transform transition-all">
                <div className="text-center mb-6">
                    <h2 className="text-2xl font-bold text-gray-800">Authorization Required</h2>
                    <p className="text-gray-500 text-sm mt-1">Please enter your PIN to authorize printing</p>
                </div>

                <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                        <input
                            type="password"
                            value={pin}
                            onChange={(e) => setPin(e.target.value)}
                            placeholder="Enter PIN"
                            className={`w-full px-4 py-3 text-center text-xl tracking-[0.5em] placeholder:text-sm placeholder:tracking-normal border-2 rounded-xl focus:ring-4 outline-none transition-all ${error ? 'border-red-500 focus:ring-red-100' : 'border-gray-200 focus:ring-indigo-100 focus:border-indigo-500'
                                }`}
                            autoFocus
                        />
                        {error && <p className="text-red-500 text-xs mt-2 text-center font-medium">{error}</p>}
                    </div>

                    <div className="flex gap-3">
                        <button
                            type="button"
                            onClick={onClose}
                            className="flex-1 px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold transition-all"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            disabled={isLoading || pin.length === 0}
                            className="flex-1 px-4 py-3 bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-300 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all flex items-center justify-center gap-2"
                        >
                            {isLoading ? (
                                <span className="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                            ) : 'Verify'}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
};
