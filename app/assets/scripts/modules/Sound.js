class Sound {
    constructor() {
        this.a = 0;
        this.audioIcon = document.getElementsByTagName("i")[0];
        this.audioTag = document.getElementsByTagName("audio")[0];
        this.iIcon = document.querySelector(".fa-volume-up");
        if(this.audioIcon || this.audioTag || this.iIcon) {
            this.events()
        }
    }

    events() {
        this.audioIcon.addEventListener("click", () => this.playAudio())
    }

    playAudio() {
        if(this.a==0) {
            this.audioTag.play();
            this.a++;
            this.iIcon.style.opacity = "1";
        } else {
            this.audioTag.pause();
            this.a--;
            this.iIcon.style.opacity = ".5";
        }
    }
}

export default Sound;