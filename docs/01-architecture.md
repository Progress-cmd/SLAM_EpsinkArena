# Infrastructure
```mermaid
swimlane-beta TB
    subgraph  
        EJeu[[Jeu]]
    end
    subgraph Client Lourd
        JBdd[(mariadb)]
        JApi[Java api]
        JFront[Java front]
        JBack[Java back]
    end
    subgraph Serveur
        SBdd[(mariadb)]
        SBack[Symfony]
        SFront[Vue.js]
    end
    subgraph  
        EInterface[[Interface]]
    end

    EJeu <--> JApi
    JApi <--> JBdd
    JBdd <--> JBack
    JBdd <--> JFront
    SBdd <--> SBack
    SBack --> SFront
    SFront <--> EInterface
```
