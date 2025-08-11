import Lightbox, { SlideImage } from "yet-another-react-lightbox";

interface LightBoxProps {
    images: SlideImage[];
    open: boolean;
    handler: () => void;
}

export const LightBox = ({ images, open, handler }: LightBoxProps) => {

    if (!images) return null;

    return (
        <Lightbox
            open={open}
            close={handler}
            slides={images}
            carousel={{
                finite: true,
                preload: 0
            }}

            styles={{ container: { backgroundColor: "rgba(0, 0, 0, .85)" } }}
        />
    )
}