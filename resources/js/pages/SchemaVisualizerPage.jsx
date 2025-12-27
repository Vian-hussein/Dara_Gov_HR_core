import React from 'react';
import SchemaVisualizer from '../components/SchemaVisualizer';

const SchemaVisualizerPage = () => {
    console.log('🗂️ SCHEMA VISUALIZER PAGE RENDERING');
    return (
        <div style={{ width: '100%', height: 'calc(100vh - 120px)' }}>
            <SchemaVisualizer />
        </div>
    );
};

export default SchemaVisualizerPage;
