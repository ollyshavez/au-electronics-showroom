import type { ReactNode } from 'react';
export function InformationPage({title,children}:{title:string;children:ReactNode}) {return <div className="container-au"><article className="info-page"><div className="section-kicker">AU Electronics · Beyond the Best</div><h1>{title}</h1>{children}</article></div>;}
