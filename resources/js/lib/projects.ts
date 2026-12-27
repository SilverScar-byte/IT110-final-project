export interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
}

export function webLink(url: string | null): url is string {
    return !!url && /^https?:\/\//i.test(url) && URL.canParse(url);
}
